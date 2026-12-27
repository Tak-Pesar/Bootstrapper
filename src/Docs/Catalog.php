<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

use Tak\Liveproto\Compiler\Parser;

use Tak\Liveproto\Compiler\Analyzer;

use Tak\Liveproto\Compiler\Ast\Declaration;

use Tak\Liveproto\Tl\Opcode;

final class Catalog {
	public const string COMMON = 'global';
	public const string OTHER = 'other';
	public const string WORD = '~[A-Za-z_][A-Za-z0-9_]*(?:\.[A-Za-z_][A-Za-z0-9_]*)?|#~';
	public const string REFERENCE = '~[A-Za-z_][A-Za-z0-9_]*(?:\.[A-Za-z_][A-Za-z0-9_]*)*~';
	private const int SPLIT = 40;
	private const int FAMILY = 3;
	private const array VERBS = array('get','set','send','edit','delete','update','toggle','check','save','read','create','join','leave','export','import','upload','report','search','reorder','resolve','accept','decline','start','stop','request','add','remove','clear','reset','change','init','confirm','cancel','finish','apply','convert','view','mark','hide','pin','unpin','by','for','to','from','with','of','in','on','all','my');

	public array $methods = array();
	public array $constructors = array();
	public array $types = array();
	public array $builtins = array();
	public array $sources = array();
	public array $groups = array();
	public array $returned = array();
	public array $accepted = array();
	public array $contained = array();
	public array $core = array();
	public string $primary = 'api.tl';

	private array $origins = array();
	private array $slugs = array();
	private array $families = array();
	private array $homes = array();

	static public function fromContents(array $contents) : self {
		$catalog = new self();
		$documents = array();
		foreach($contents as $source => $content):
			$documents []= $catalog->read(strval($source),$content);
		endforeach;
		Analyzer::check(...$documents);
		$catalog->index();
		return $catalog;
	}
	static public function compare(string $first,string $second) : int {
		return strcasecmp($first,$second) ?: strcmp($first,$second);
	}
	static public function words(string $name) : array {
		$position = strpos($name,chr(46));
		preg_match_all('~[A-Z]+(?![a-z])|[A-Z]?[a-z]+|[0-9]+~',$position === false ? $name : substr($name,$position + 1),$matches);
		return $matches[false];
	}
	static public function stems(string $name) : array {
		return array_map(fn(string $word) : string => strlen($word) > 3 ? rtrim(strtolower($word),chr(115)) : strtolower($word),self::words($name));
	}
	public function layer(? string $source = null) : int {
		return intval($this->sources[$source ?? $this->primary]['layer'] ?? 0);
	}
	public function table(Kind $kind) : array {
		return match($kind){
			Kind::METHOD => $this->methods,
			Kind::CONSTRUCTOR => $this->constructors,
			Kind::TYPE => $this->types
		};
	}
	public function has(Kind $kind,string $name) : bool {
		return array_key_exists($name,$this->table($kind));
	}
	public function slug(Kind $kind,string $name) : string {
		return $this->slugs[$kind->value][$name] ?? $name;
	}
	public function path(Kind $kind,string $name) : string {
		return $kind->value.chr(47).$this->slug($kind,$name).chr(47);
	}
	public function group(Kind $kind,string $name) : string {
		return $this->homes[$kind->value][$name] ?? self::COMMON;
	}
	public function family(string $type) : string {
		return $this->families[$type] ?? strval(null);
	}
	public function schema(Kind $kind,string $name) : string {
		return basename(strval(array_key_first($this->origins[$kind->value][$name] ?? array($this->primary=>true))),'.tl');
	}
	public function resolve(string $name,Definition $definition) : ? array {
		if($name === chr(35)):
			return array('core','flags');
		elseif(array_key_exists($name,$definition->declaration->variables) or $name === 'Type'):
			return null;
		elseif(in_array($name,array('Vector','vector'),true)):
			return array('core','vector');
		elseif($name !== 'Bool' and array_key_exists($name,Opcode::PRIMITIVES)):
			return array('core',$name);
		endif;
		$space = $definition->declaration->space();
		$names = (is_null($space) or str_contains($name,chr(46))) ? array($name) : array($name,$space.chr(46).$name);
		$position = strrpos($name,chr(46));
		$kind = ctype_lower($name[$position === false ? 0 : $position + 1]) ? Kind::CONSTRUCTOR : Kind::TYPE;
		foreach($names as $candidate):
			if(isset($this->origins[$kind->value][$candidate][$definition->source])):
				return array($kind->value,$candidate);
			endif;
		endforeach;
		foreach($names as $candidate):
			if(isset($this->origins[$kind->value][$candidate])):
				return array($kind->value,$candidate);
			endif;
		endforeach;
		return array_key_exists($name,Opcode::PRIMITIVES) ? array('core',$name) : null;
	}
	public function mentions(string $text,? string $self = null) : array {
		$found = array();
		preg_match_all(self::REFERENCE,$text,$matches,PREG_OFFSET_CAPTURE);
		foreach($matches[false] as list($word,$offset)):
			if(str_contains($word,chr(46)) === false and preg_match('~[a-z0-9][A-Z]~',$word) === 0):
				continue;
			endif;
			$parts = explode(chr(46),$word);
			for($size = min(2,count($parts));$size > 0;$size--):
				$candidate = implode(chr(46),array_slice($parts,0,$size));
				$kind = array_find(array(Kind::METHOD,Kind::CONSTRUCTOR,Kind::TYPE),fn(Kind $kind) : bool => $this->has($kind,$candidate));
				if(is_null($kind) === false and $kind->value.chr(58).$candidate !== $self and ($size > 1 or preg_match('~[a-z0-9][A-Z]~',$candidate))):
					$found []= array($offset,$kind,$candidate);
					break;
				endif;
			endfor;
		endforeach;
		return $found;
	}
	public function related(Definition $definition,int $limit = 8) : array {
		$words = self::stems($definition->name);
		$scores = array();
		foreach($this->groups[$definition->group][$definition->kind->value] ?? array() as $name):
			if($name !== $definition->name):
				$others = self::stems($name);
				$shared = array_intersect($words,$others);
				if(empty(array_diff($shared,self::VERBS)) === false):
					$scores[$name] = count($shared) * 4 + count(array_diff($shared,self::VERBS)) * 4 - count($others);
				endif;
			endif;
		endforeach;
		uksort($scores,fn(string $first,string $second) : int => ($scores[$second] <=> $scores[$first]) ?: self::compare($first,$second));
		return array_slice(array_keys($scores),0,$limit);
	}
	public function count() : int {
		return array_sum(array_map(fn(Definition $definition) : int => count($definition->all()),array(...array_values($this->methods),...array_values($this->constructors)))) + count($this->builtins);
	}
	private function read(string $source,string $content) : object {
		$document = Parser::fromString($content,$source);
		if(empty($this->sources)):
			$this->primary = $source;
		endif;
		$layers = array();
		foreach($document->declarations as $declaration):
			if($declaration->isPlain()):
				$this->declare($source,$declaration,intval($declaration->layer ?? $document->layer));
				$layers[intval($declaration->layer ?? $document->layer)] = true;
			else:
				$this->builtins []= array('source'=>$source,'text'=>$declaration->text,'name'=>$declaration->name,'id'=>$declaration->id);
			endif;
		endforeach;
		ksort($layers);
		$this->sources[$source] = array('layer'=>intval($document->layer ?? array_key_last($layers)),'layers'=>array_keys(array_diff_key($layers,array(0=>true))),'content'=>$content,'declarations'=>count($document->declarations));
		return $document;
	}
	private function declare(string $source,Declaration $declaration,int $layer) : void {
		$kind = $declaration->function ? Kind::METHOD : Kind::CONSTRUCTOR;
		$group = $declaration->space() ?? ($source === $this->primary ? self::COMMON : basename($source,'.tl'));
		$definition = new Definition($kind,$declaration->name,$declaration->id ?? Analyzer::crc($declaration),$source,$group,$layer,$declaration);
		if($declaration->function):
			$table = & $this->methods;
		else:
			$table = & $this->constructors;
		endif;
		$existing = $table[$declaration->name] ?? null;
		if(is_null($existing)):
			$table[$declaration->name] = $definition;
		elseif($definition->layer >= $existing->layer):
			$definition->versions = $existing->all();
			$existing->versions = array();
			$table[$declaration->name] = $definition;
		else:
			$existing->versions []= $definition;
			usort($existing->versions,fn(Definition $first,Definition $second) : int => $second->layer <=> $first->layer);
		endif;
		$this->origins[$kind->value][$declaration->name][$source] = true;
	}
	private function index() : void {
		foreach($this->constructors as $definition):
			$type = $definition->declaration->result->name;
			$definition->type = $type;
			$this->types[$type] []= $definition;
			$this->origins[Kind::TYPE->value][$type][$definition->source] = true;
			$this->homes[Kind::TYPE->value][$type] ??= str_contains($type,chr(46)) ? substr($type,0,strrpos($type,chr(46))) : $definition->group;
		endforeach;
		foreach(array(Kind::METHOD,Kind::CONSTRUCTOR,Kind::TYPE) as $kind):
			$seen = array();
			foreach($this->table($kind) as $name => $entry):
				$name = strval($name);
				$key = strtolower($name);
				$this->slugs[$kind->value][$name] = array_key_exists($key,$seen) ? $name.chr(45).substr(hash('sha256',$name),0,8) : $name;
				$seen[$key] = true;
				$group = $entry instanceof Definition ? $entry->group : $this->homes[$kind->value][$name];
				$this->homes[$kind->value][$name] = $group;
				$this->groups[$group][$kind->value] []= $name;
			endforeach;
		endforeach;
		foreach($this->groups as $group => $kinds):
			foreach(array(Kind::METHOD,Kind::CONSTRUCTOR,Kind::TYPE) as $kind):
				$names = $kinds[$kind->value] ?? array();
				usort($names,self::compare(...));
				$this->groups[$group][$kind->value] = $names;
			endforeach;
		endforeach;
		uksort($this->groups,fn(string $first,string $second) : int => (intval($second === self::COMMON) <=> intval($first === self::COMMON)) ?: self::compare($first,$second));
		foreach($this->groups as $group => $kinds):
			$this->split(strval($group),$kinds[Kind::TYPE->value]);
		endforeach;
		foreach(array(...array_values($this->methods),...array_values($this->constructors)) as $definition):
			$this->connect($definition);
		endforeach;
		foreach(array('returned','accepted','contained') as $relation):
			foreach($this->$relation as $target => $names):
				$names = array_keys($names);
				usort($names,self::compare(...));
				$this->$relation[$target] = $names;
			endforeach;
			ksort($this->$relation,SORT_STRING);
		endforeach;
	}
	private function split(string $group,array $types) : void {
		if(count($types) <= self::SPLIT):
			return;
		endif;
		$first = fn(string $type) : string => strval(current(self::words($type)));
		$counts = array_count_values(array_map($first,$types));
		$merge = fn(string $word) : string => (str_ends_with($word,chr(115)) and array_key_exists(substr($word,0,-1),$counts)) ? substr($word,0,-1) : $word;
		$totals = array();
		foreach($counts as $word => $count):
			$totals[$merge(strval($word))] = ($totals[$merge(strval($word))] ?? 0) + $count;
		endforeach;
		foreach($types as $type):
			$word = $merge($first($type));
			$this->families[$type] = $totals[$word] >= self::FAMILY ? $word : self::OTHER;
		endforeach;
	}
	private function connect(Definition $definition) : void {
		$links = array();
		$mentions = function(string $text) use($definition,& $links) : array {
			$found = array();
			preg_match_all(self::WORD,$text,$matches);
			foreach($matches[false] as $name):
				$target = $this->resolve($name,$definition);
				if(is_null($target) === false and $target[false] === 'core'):
					$this->core[$target[true]] = ($this->core[$target[true]] ?? 0) + 1;
				elseif(is_null($target) === false):
					$found[implode(chr(58),$target)] = true;
					$links[implode(chr(58),$target)] = $target;
				endif;
			endforeach;
			return array_keys($found);
		};
		foreach($definition->arguments as $argument):
			foreach($mentions($argument->type) as $target):
				if($definition->kind === Kind::METHOD):
					$this->accepted[$target][$definition->name] = true;
				else:
					$this->contained[$target][$definition->name] = true;
				endif;
			endforeach;
		endforeach;
		if($definition->kind === Kind::METHOD):
			foreach($mentions($definition->result()) as $index => $target):
				$this->returned[$target][$definition->name] = true;
				if($index === 0):
					$definition->type = substr($target,strpos($target,chr(58)) + 1);
				endif;
			endforeach;
		endif;
		$definition->links = array_values($links);
	}
}

?>