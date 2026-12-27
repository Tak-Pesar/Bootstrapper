<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tools;

use Tak\Liveproto\Compiler\Compiler;

use Tak\Liveproto\Compiler\Parser;

use Tak\Liveproto\Compiler\Ast\Parameter;

final class Changelog {
	public const int VERSION = 1;
	public const int LIMIT = 120000;
	private const array KINDS = array('constructors'=>'constructor','methods'=>'method');

	public function __construct(private readonly Archive $archive){
	}
	static public function declarations(array $contents) : array {
		$list = array_fill_keys(array_keys(self::KINDS),array());
		foreach(Compiler::parse($contents) as $document):
			foreach($document->declarations as $declaration):
				if(is_null($declaration->id) === false and $declaration->isPlain()):
					$kind = $declaration->function ? 'methods' : 'constructors';
					$id = sprintf('%08x',$declaration->id);
					$key = array_key_exists($declaration->name,$list[$kind]) ? $declaration->name.chr(35).$id : $declaration->name;
					$list[$kind][$key] = array('name'=>$declaration->name,'id'=>$id,'type'=>$declaration->result->text,'text'=>$declaration->text);
				endif;
			endforeach;
		endforeach;
		return $list;
	}
	static public function compare(array $before,array $after) : array {
		$changes = array();
		foreach(array_keys(self::KINDS) as $kind):
			$added = array_diff_key($after[$kind],$before[$kind]);
			$removed = array_diff_key($before[$kind],$after[$kind]);
			$changed = array();
			foreach(array_intersect_key($after[$kind],$before[$kind]) as $key => $entry):
				$old = $before[$kind][$key];
				if($old['id'] !== $entry['id'] or self::normal($old['text']) !== self::normal($entry['text'])):
					$changed[$key] = array('name'=>$entry['name'],'type'=>$entry['type'],'before'=>array('id'=>$old['id'],'text'=>$old['text']),'after'=>array('id'=>$entry['id'],'text'=>$entry['text']));
				endif;
			endforeach;
			$changes[$kind] = array_map(self::sorted(...),array('added'=>$added,'removed'=>$removed,'changed'=>$changed));
		endforeach;
		$types = array_map(fn(array $list) : array => array_values(array_unique(array_column($list['constructors'],'type'))),array($before,$after));
		$changes['types'] = array_map(self::sorted(...),array('added'=>array_values(array_diff($types[1],$types[0])),'removed'=>array_values(array_diff($types[0],$types[1]))));
		return $changes;
	}
	static public function count(array $changes) : int {
		return array_sum(array_map(fn(array $lists) : int => array_sum(array_map(count(...),$lists)),$changes));
	}
	static public function notes(array $steps,string $more = 'schemas/CHANGELOG.md') : string {
		foreach(array(true,false) as $full):
			$text = implode(chr(10),array_map(fn(array $step) : string => self::step($step,$full),$steps));
			if(strlen($text) <= self::LIMIT):
				return $text;
			endif;
		endforeach;
		return substr($text,0,intval(strrpos(substr($text,0,self::LIMIT),chr(10)))).chr(10).chr(10).'The rest is in '.$more.chr(10);
	}
	public function build() : array {
		$entries = array();
		$previous = null;
		$before = array_fill_keys(array_keys(self::KINDS),array());
		$references = $this->archive->references();
		foreach($this->archive->layers() as $layer => $snapshot):
			$after = self::declarations($snapshot->sources());
			$main = $snapshot->metadata['files'][0];
			$mixed = (is_null($previous) === false and $previous->repository !== $snapshot->repository);
			$pair = ($mixed and $previous->format() !== $snapshot->format()) ? array_map(fn(Snapshot $side) : ? Snapshot => $side->format() === 'json' ? $side : ($references[$side->layer] ?? null),array($previous,$snapshot)) : array();
			$json = count(array_filter($pair)) === 2;
			$entries []= array(
				'layer'=>$layer,
				'previous'=>$previous?->layer,
				'revision'=>$snapshot->revision,
				'date'=>$snapshot->format() === 'json' ? null : substr($snapshot->metadata['date'],0,10),
				'path'=>$snapshot->path,
				'format'=>$snapshot->format(),
				'compared'=>$json ? 'json' : $snapshot->format(),
				'source'=>array('repository'=>$snapshot->repository,'path'=>$main['path'],'commit'=>$main['commit'],'url'=>$main['url']),
				'files'=>$snapshot->names(),
				'changes'=>match(true){
					$json => self::compare(...array_map(fn(Snapshot $side) : array => self::declarations($side->sources()),$pair)),
					$mixed => self::compare(self::scope($previous,$before,$snapshot),self::scope($snapshot,$after,$previous)),
					default => self::compare($before,$after)
				}
			);
			$previous = $snapshot;
			$before = $after;
		endforeach;
		return array('version'=>self::VERSION,'latest'=>$previous?->layer,'missing'=>$this->archive->missing(),'layers'=>$entries);
	}
	public function markdown(array $data) : string {
		$entries = array_reverse($data['layers']);
		$lines = array('# TL Layer Changelog',strval(null));
		$lines []= 'Every layer of the Telegram API schema that is preserved in [`schemas/layers`](layers) , compared with the archived layer before it';
		$lines []= strval(null);
		$lines []= 'This file is generated from the archived schema files by `php tools/run.php changelog` , the complete declarations of every change are in [`changelog.json`](changelog.json)';
		$lines []= strval(null);
		if(empty($entries) === false):
			$lines []= '* Archived layers : '.count($entries).' , from layer '.end($entries)['layer'].' to layer '.reset($entries)['layer'];
			$lines []= '* Layers without an official source : '.(empty($data['missing']) ? 'none' : self::ranges($data['missing']));
			$lines []= strval(null);
		endif;
		$lines []= '| Layer | Date | Source | Constructors | Methods | Types |';
		$lines []= '|---|---|---|---|---|---|';
		foreach($entries as $entry):
			$lines []= '| [Layer '.$entry['layer'].'](#layer-'.$entry['layer'].') | '.($entry['date'] ?? 'unknown').' | '.$entry['source']['repository'].' | '.implode(' | ',array_map(self::tally(...),$entry['changes'])).' |';
		endforeach;
		foreach($entries as $index => $entry):
			$previous = $entries[$index + 1] ?? null;
			array_push($lines,strval(null),'## Layer '.$entry['layer'],strval(null),...self::section($entry,$previous,false));
		endforeach;
		return implode(chr(10),$lines).chr(10);
	}
	public function write() : bool {
		$data = $this->build();
		$json = Archive::put($this->archive->root.DIRECTORY_SEPARATOR.'changelog.json',Archive::encode($data));
		$text = Archive::put($this->archive->root.DIRECTORY_SEPARATOR.'CHANGELOG.md',$this->markdown($data));
		return $json or $text;
	}
	public function current() : bool {
		$data = $this->build();
		return @file_get_contents($this->archive->root.DIRECTORY_SEPARATOR.'changelog.json') === Archive::encode($data) and @file_get_contents($this->archive->root.DIRECTORY_SEPARATOR.'CHANGELOG.md') === $this->markdown($data);
	}
	static private function api(Snapshot $snapshot) : array {
		$content = current($snapshot->sources());
		$primary = Origin::all()[$snapshot->repository]->primary;
		$position = $primary ? false : strrpos($content,'---types---');
		return self::declarations(array(current($snapshot->names())=>$position === false ? $content : substr($content,$position)));
	}
	static private function scope(Snapshot $snapshot,array $all,Snapshot $other) : array {
		$own = self::api($snapshot);
		$wanted = self::api($other);
		foreach(array_keys(self::KINDS) as $kind):
			$own[$kind] += array_intersect_key($all[$kind],$wanted[$kind]);
		endforeach;
		return $own;
	}
	static private function normal(string $text) : string {
		return trim(preg_replace('~\s+~',chr(32),$text));
	}
	static private function sorted(array $list) : array {
		array_is_list($list) ? sort($list,SORT_STRING) : ksort($list,SORT_STRING);
		return array_values($list);
	}
	static private function tally(array $lists) : string {
		$signs = array('added'=>'+','removed'=>'-','changed'=>'~');
		$parts = array();
		foreach($lists as $name => $list):
			if(empty($list) === false):
				$parts []= $signs[$name].count($list);
			endif;
		endforeach;
		return empty($parts) ? '0' : implode(chr(32),$parts);
	}
	static private function ranges(array $numbers) : string {
		$ranges = array();
		foreach($numbers as $number):
			$last = array_key_last($ranges);
			if(is_null($last) === false and end($ranges[$last]) === $number - 1):
				$ranges[$last][1] = $number;
			else:
				$ranges []= array($number);
			endif;
		endforeach;
		return implode(' , ',array_map(fn(array $range) : string => implode(' - ',$range),$ranges));
	}
	static private function names(array $list) : string {
		return implode(' , ',array_map(fn(array | string $item) : string => chr(96).(is_array($item) ? $item['name'] : $item).chr(96),$list));
	}
	static private function parameters(string $text) : array {
		$declaration = current(Parser::fromString($text)->declarations);
		$parameters = array_filter($declaration->parameters,fn(Parameter $parameter) : bool => is_null($parameter->name) === false);
		return array(array_column(array_map(fn(Parameter $parameter) : array => array($parameter->name,$parameter->text),$parameters),1,0),$declaration->result->text);
	}
	static private function details(array $item) : string {
		$parts = array();
		if($item['before']['id'] !== $item['after']['id']):
			$parts []= 'id `'.$item['before']['id'].'` → `'.$item['after']['id'].'`';
		endif;
		list($old,$from) = self::parameters($item['before']['text']);
		list($new,$to) = self::parameters($item['after']['text']);
		foreach(array_diff_key($new,$old) as $name => $type):
			$parts []= 'added `'.$name.chr(58).$type.'`';
		endforeach;
		foreach(array_diff_key($old,$new) as $name => $type):
			$parts []= 'removed `'.$name.chr(58).$type.'`';
		endforeach;
		foreach(array_intersect_key($new,$old) as $name => $type):
			if($old[$name] !== $type):
				$parts []= '`'.$name.'` from `'.$old[$name].'` to `'.$type.'`';
			endif;
		endforeach;
		if(array_keys(array_intersect_key($new,$old)) !== array_keys(array_intersect_key($old,$new))):
			$parts []= 'parameters reordered';
		endif;
		if($from !== $to):
			$parts []= 'result from `'.$from.'` to `'.$to.'`';
		endif;
		return empty($parts) ? 'declaration rewritten' : implode(' , ',$parts);
	}
	static private function origin(array $entry,? array $previous) : array {
		$lines = array();
		$line = ($entry['date'] ?? 'JSON schema of Telegram Android').(empty($entry['source']['commit']) ? strval(null) : ' , ['.$entry['source']['repository'].'@'.substr($entry['source']['commit'],0,8).']('.$entry['source']['url'].')');
		$line .= $entry['revision'] > 1 ? ' , revision '.$entry['revision'] : strval(null);
		if(is_null($previous) === false):
			$line .= $previous['layer'] === $entry['layer'] ? ' , compared with the revision before it' : ' , compared with layer '.$previous['layer'];
			$skipped = $entry['layer'] - $previous['layer'] > 1 ? range($previous['layer'] + 1,$entry['layer'] - 1) : array();
			$line .= empty($skipped) ? strval(null) : ' ( '.self::ranges($skipped).' not archived )';
		endif;
		$lines []= $line;
		$formats = array_map(fn(? array $side) : string => $side['format'] ?? 'tl',array($previous,$entry));
		if(is_null($previous) === false and in_array('json',$formats,true) and $formats[0] !== $formats[1] and ($entry['compared'] ?? null) === 'json'):
			array_push($lines,strval(null),'Layer '.($formats[1] === 'json' ? $entry['layer'] : $previous['layer']).' is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema');
		elseif(is_null($previous) === false and $previous['source']['repository'] !== $entry['source']['repository']):
			array_push($lines,strval(null),'The two layers come from different sources ( '.$previous['source']['repository'].' and '.$entry['source']['repository'].' ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer');
		endif;
		return $lines;
	}
	static private function section(array $entry,? array $previous,bool $full) : array {
		$lines = self::origin($entry,$previous);
		$changes = $entry['changes'];
		if(is_null($previous) and is_null($entry['previous'])):
			array_push($lines,strval(null),'The first archived layer , '.count($changes['constructors']['added']).' constructors and '.count($changes['methods']['added']).' methods');
			return $lines;
		endif;
		if(self::count($changes) === 0):
			array_push($lines,strval(null),'No declaration changed');
			return $lines;
		endif;
		array_push($lines,strval(null),'| | Added | Removed | Changed |','|---|---|---|---|');
		foreach($changes as $kind => $lists):
			$lines []= '| '.ucfirst($kind).' | '.count($lists['added']).' | '.count($lists['removed']).' | '.(array_key_exists('changed',$lists) ? count($lists['changed']) : strval(null)).' |';
		endforeach;
		foreach(array_keys(self::KINDS) as $kind):
			$lists = $changes[$kind];
			if($full):
				$diff = array();
				foreach($lists['added'] as $item):
					$diff []= '+ '.self::normal($item['text']);
				endforeach;
				foreach($lists['removed'] as $item):
					$diff []= '- '.self::normal($item['text']);
				endforeach;
				foreach($lists['changed'] as $item):
					array_push($diff,'- '.self::normal($item['before']['text']),'+ '.self::normal($item['after']['text']));
				endforeach;
				if(empty($diff) === false):
					array_push($lines,strval(null),'**'.ucfirst($kind).'**',strval(null),'```diff',...array(...$diff,'```'));
				endif;
			else:
				foreach(array('added','removed') as $name):
					if(empty($lists[$name]) === false):
						array_push($lines,strval(null),'**'.ucfirst($name).chr(32).$kind.'** : '.self::names($lists[$name]));
					endif;
				endforeach;
				if(empty($lists['changed']) === false):
					array_push($lines,strval(null),'**Changed '.$kind.'**',strval(null));
					foreach($lists['changed'] as $item):
						$lines []= '* `'.$item['name'].'` : '.self::details($item);
					endforeach;
				endif;
			endif;
		endforeach;
		foreach($changes['types'] as $name => $list):
			if(empty($list) === false):
				array_push($lines,strval(null),'**'.ucfirst($name).' types** : '.self::names($list));
			endif;
		endforeach;
		return $lines;
	}
	static private function step(array $step,bool $full) : string {
		return implode(chr(10),array('## '.$step['title'],strval(null),...self::section($step['entry'],$step['previous'],$full))).chr(10);
	}
}

?>