<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

final class Markdown {
	public const string FILE = 'README.md';
	public const string LAYERS = 'layers.md';
	private const int CLIP = 150;
	private const array SIGNS = array('added'=>'+','changed'=>'~','removed'=>'-');

	public function __construct(private readonly Catalog $catalog,private readonly Descriptions $descriptions,private readonly History $history,private readonly array $texts,private readonly array $settings){
	}
	static public function escape(string $text) : string {
		return preg_replace('~[\\\\`*_\[\]<>|\~#]~','\\\\$0',str_replace(array(chr(13),chr(10),chr(38)),array(strval(null),chr(32),'&amp;'),$text));
	}
	static public function code(string $text) : string {
		return $text === strval(null) ? $text : chr(96).$text.chr(96);
	}
	static public function block(array $lines,string $language = 'tl') : string {
		return implode(chr(10),array(str_repeat(chr(96),3).$language,...$lines,str_repeat(chr(96),3)));
	}
	static public function table(array $head,array $rows) : string {
		$line = fn(array $cells) : string => '| '.implode(' | ',$cells).' |';
		return implode(chr(10),array($line($head),$line(array_fill(0,count($head),'---')),...array_map($line,$rows)));
	}
	static public function facts(array $facts) : string {
		return implode(chr(10),array_map(fn(string $label,string $value) : string => '* '.$label.' : '.$value,array_keys($facts),$facts));
	}
	static public function page(array $blocks) : string {
		return implode(chr(10).chr(10),array_filter($blocks,fn(string $block) : bool => $block !== strval(null))).chr(10);
	}
	public function listed(Kind $kind) : string {
		return $kind->plural().'.md';
	}
	public function file(Kind $kind,string $name) : string {
		return $this->catalog->path($kind,$name).self::FILE;
	}
	public function files() : \Generator {
		yield self::FILE => $this->home();
		foreach(array(Kind::METHOD,Kind::TYPE,Kind::CONSTRUCTOR) as $kind):
			yield $this->listed($kind) => $this->listing($kind);
		endforeach;
		foreach(array(...array_values($this->catalog->methods),...array_values($this->catalog->constructors)) as $definition):
			yield $this->file($definition->kind,$definition->name) => $this->definition($definition);
		endforeach;
		foreach(array_keys($this->catalog->types) as $type):
			yield $this->file(Kind::TYPE,strval($type)) => $this->type(strval($type));
		endforeach;
		if(empty($this->history->layers) === false):
			yield self::LAYERS => $this->layers();
			foreach(array_keys($this->history->layers) as $layer):
				yield $this->changes($layer) => $this->layer($layer);
			endforeach;
		endif;
	}
	public function home() : string {
		$from = self::FILE;
		$lists = array();
		foreach(array(Kind::METHOD,Kind::TYPE,Kind::CONSTRUCTOR) as $kind):
			$lists []= '* '.$this->link($this->text('nav.'.$kind->plural()),$this->listed($kind),$from).' : '.$this->text('list.'.$kind->plural(),count($this->catalog->table($kind)));
		endforeach;
		if(empty($this->history->layers) === false):
			$lists []= '* '.$this->link($this->text('nav.layers'),self::LAYERS,$from).' : '.$this->text('layers.lead');
		endif;
		$files = array();
		foreach($this->catalog->sources as $source => $information):
			$layers = count($information['layers']) > 1 ? current($information['layers']).' - '.end($information['layers']) : ($information['layer'] > 0 ? strval($information['layer']) : strval(null));
			$json = basename(strval($source),'.tl').'.json';
			$files []= array($this->link(self::code(strval($source)),'schema/'.$source,$from),$this->link(self::code($json),'schema/'.$json,$from),$this->text('schema.'.basename(strval($source),'.tl')),$layers,Layout::number($information['declarations']),self::code(hash('sha256',$information['content'])));
		endforeach;
		$spaces = array();
		foreach($this->catalog->groups as $group => $kinds):
			$counts = array_map(fn(Kind $kind) : string => empty($kinds[$kind->value]) ? strval(null) : $this->link(Layout::number(count($kinds[$kind->value])),$this->listed($kind).chr(35).$group,$from),array(Kind::METHOD,Kind::TYPE,Kind::CONSTRUCTOR));
			$spaces []= array(self::code(strval($group)),...$counts);
		endforeach;
		return self::page(array(
			'# '.$this->settings['name'],
			$this->text('home.lead'),
			self::facts(array($this->text('home.layer')=>strval($this->catalog->layer()),$this->settings['name']=>$this->website(strval(null)))),
			implode(chr(10),$lists),
			'## '.$this->text('nav.schema'),
			$this->text('files.lead'),
			self::table(array($this->text('files.file'),'JSON',$this->text('files.schema'),$this->text('home.layer'),$this->text('files.declarations'),'SHA-256'),$files),
			'## '.$this->text('nav.spaces'),
			self::table(array($this->text('kind.namespace'),$this->text('nav.methods'),$this->text('nav.types'),$this->text('nav.constructors')),$spaces)
		));
	}
	public function listing(Kind $kind) : string {
		$from = $this->listed($kind);
		$plural = $kind->plural();
		$access = ($kind === Kind::METHOD and empty(array_filter(array_keys($this->catalog->methods),fn(int | string $name) : bool => is_null($this->descriptions->access(strval($name))) === false)) === false);
		$head = match($kind){
			Kind::METHOD => array($this->text('kind.method'),...($access ? array($this->text('access.title')) : array()),$this->text('param.description')),
			Kind::TYPE => array($this->text('kind.type'),$this->text('nav.constructors'),$this->text('param.description')),
			Kind::CONSTRUCTOR => array($this->text('kind.constructor'),$this->text('doc.id'),$this->text('kind.type'),$this->text('param.description'))
		};
		$jumps = array();
		$sections = array();
		foreach($this->catalog->groups as $group => $kinds):
			$names = $kinds[$kind->value];
			if(empty($names)):
				continue;
			endif;
			$rows = array();
			foreach($names as $name):
				$description = self::escape($this->clip($this->descriptions->of($kind,$name)));
				$rows []= match($kind){
					Kind::METHOD => array($this->reference($kind,$name,$from),...($access ? array($this->access($name)) : array()),$description),
					Kind::TYPE => array($this->reference($kind,$name,$from),strval(count($this->catalog->types[$name])),$description),
					Kind::CONSTRUCTOR => array($this->reference($kind,$name,$from),self::code(chr(35).$this->catalog->constructors[$name]->hex()),$this->owner($this->catalog->constructors[$name],$from),$description)
				};
			endforeach;
			$jumps []= '['.$group.'](#'.$group.') '.Layout::number(count($names));
			$sections []= '## '.$group;
			$sections []= self::table($head,$rows);
		endforeach;
		return self::page(array(
			$this->trail(array(array($this->text('nav.'.$plural),null)),$from),
			'# '.$this->text('nav.'.$plural),
			$this->text('list.'.$plural,count($this->catalog->table($kind))),
			implode(' , ',$jumps),
			...$sections
		));
	}
	public function definition(Definition $definition) : string {
		$kind = $definition->kind;
		$name = $definition->name;
		$from = $this->file($kind,$name);
		$self = $kind->value.chr(58).$name;
		$type = $definition->type;
		$known = (is_null($type) === false and $this->catalog->has(Kind::TYPE,$type));
		$facts = array($this->text('doc.id')=>self::code(chr(35).$definition->hex()),$this->text('files.schema')=>$this->text('schema.'.$definition->schema()).($definition->layer > 0 ? ' , '.$this->text('home.layer').chr(32).$definition->layer : strval(null)));
		$since = array_find(array_reverse($this->history->timeline($kind,$name)),fn(array $entry) : bool => $entry['change'] === 'added');
		if($definition->source === $this->catalog->primary and is_null($since) === false):
			$facts[$this->text('layers.added')] = $this->link($this->text('home.layer').chr(32).$since['layer'],$this->changes($since['layer']),$from);
		endif;
		if($kind === Kind::METHOD and $this->access($name) !== strval(null)):
			$facts[$this->text('access.title')] = $this->access($name);
		endif;
		$facts[$this->settings['name']] = $this->website($this->catalog->path($kind,$name));
		if($definition->source === $this->catalog->primary):
			$facts[$this->text('doc.official')] = $this->outside($this->settings['telegram'].chr(47).$kind->value.chr(47).$name);
		endif;
		$blocks = array(
			$this->trail(array(array($this->text('nav.'.$kind->plural()),$this->listed($kind)),array($definition->group,$this->listed($kind).chr(35).$definition->group),array($definition->short(),null)),$from),
			'# '.self::escape($name),
			$this->describe($this->descriptions->of($kind,$name),$from,$self),
			self::block(array($definition->text())),
			self::facts($facts)
		);
		if(empty($definition->arguments) === false):
			$rows = array();
			foreach($definition->arguments as $argument):
				$presence = $this->text('param.'.$argument->presence()).(is_null($argument->flag) ? strval(null) : chr(32).self::code($argument->flag.chr(46).$argument->bit));
				$rows []= array(self::code($argument->name),$this->typed($argument->type,$definition,$from),$presence,$this->describe($this->descriptions->parameter($kind,$name,$argument->name),$from,$self));
			endforeach;
			$blocks []= '## '.$this->text('doc.parameters');
			$blocks []= self::table(array($this->text('param.name'),$this->text('param.type'),$this->text('param.presence'),$this->text('param.description')),$rows);
		endif;
		if($kind === Kind::METHOD):
			$blocks []= '## '.$this->text('doc.result');
			$blocks []= $this->typed($definition->result(),$definition,$from);
			if($known):
				$blocks []= $this->text('doc.possible').' : '.$this->references(Kind::CONSTRUCTOR,array_map(fn(Definition $constructor) : string => $constructor->name,$this->catalog->types[$type]),$from);
			endif;
		elseif($known):
			$siblings = array_values(array_filter(array_map(fn(Definition $constructor) : string => $constructor->name,$this->catalog->types[$type]),fn(string $other) : bool => $other !== $name));
			$blocks []= '## '.$this->text('doc.type');
			$blocks []= $this->reference(Kind::TYPE,$type,$from);
			if(empty($siblings) === false):
				$blocks []= $this->text('doc.siblings').' : '.$this->references(Kind::CONSTRUCTOR,$siblings,$from);
			endif;
		endif;
		$errors = $kind === Kind::METHOD ? $this->descriptions->errors($name) : array();
		if(empty($errors) === false):
			$blocks []= '## '.$this->text('doc.errors');
			$blocks []= self::table(array($this->text('error.code'),$this->text('error.name'),$this->text('param.description')),array_map(fn(array $error) : array => array(strval($error['code']),self::code($error['name']),$this->describe($error['description'],$from,$self)),$errors));
		endif;
		if(empty($definition->versions) === false):
			$blocks []= '## '.$this->text('doc.versions');
			$blocks []= self::table(array($this->text('home.layer'),$this->text('doc.signature')),array_map(fn(Definition $version) : array => array(strval($version->layer),self::code($version->text())),$definition->versions));
		endif;
		array_push($blocks,...$this->usage($kind === Kind::CONSTRUCTOR ? array($self) : array(),$from));
		$related = $this->catalog->related($definition);
		if(empty($related) === false):
			$blocks []= '## '.$this->text('doc.related');
			$blocks []= $this->references($kind,$related,$from);
		endif;
		array_push($blocks,...$this->timeline($kind,$name,$from));
		return self::page($blocks);
	}
	public function type(string $name) : string {
		$from = $this->file(Kind::TYPE,$name);
		$self = Kind::TYPE->value.chr(58).$name;
		$group = $this->catalog->group(Kind::TYPE,$name);
		$schema = $this->catalog->schema(Kind::TYPE,$name);
		$constructors = $this->catalog->types[$name];
		$facts = array($this->text('files.schema')=>$this->text('schema.'.$schema),$this->settings['name']=>$this->website($this->catalog->path(Kind::TYPE,$name)));
		if($schema === basename($this->catalog->primary,'.tl')):
			$facts[$this->text('doc.official')] = $this->outside($this->settings['telegram'].'/type/'.$name);
		endif;
		$rows = array();
		foreach($constructors as $constructor):
			$rows []= array($this->reference(Kind::CONSTRUCTOR,$constructor->name,$from),self::code(chr(35).$constructor->hex()),self::escape($this->clip($this->descriptions->of(Kind::CONSTRUCTOR,$constructor->name))));
		endforeach;
		return self::page(array(
			$this->trail(array(array($this->text('nav.types'),$this->listed(Kind::TYPE)),array($group,$this->listed(Kind::TYPE).chr(35).$group),array(str_contains($name,chr(46)) ? substr($name,strrpos($name,chr(46)) + 1) : $name,null)),$from),
			'# '.self::escape($name),
			$this->describe($this->descriptions->of(Kind::TYPE,$name),$from,$self),
			self::facts($facts),
			'## '.$this->text('doc.constructors'),
			self::table(array($this->text('kind.constructor'),$this->text('doc.id'),$this->text('param.description')),$rows),
			'## '.$this->text('doc.signature'),
			self::block(array_map(fn(Definition $constructor) : string => $constructor->text(),$constructors)),
			...$this->usage(array($self),$from),
			...$this->timeline(Kind::TYPE,$name,$from)
		));
	}
	public function layers() : string {
		$from = self::LAYERS;
		$rows = array();
		foreach(array_reverse(array_keys($this->history->layers)) as $number):
			$layer = $this->history->layers[$number];
			$rows []= array($this->link($this->text('home.layer').chr(32).$number,$this->changes($number),$from),strval($layer['date'] ?? null),$this->source($layer),...array_map($this->counts(...),$this->history->counts($number)));
		endforeach;
		return self::page(array(
			$this->trail(array(array($this->text('nav.layers'),null)),$from),
			'# '.$this->text('layers.title'),
			$this->text('layers.lead'),
			self::facts(array($this->text('home.latest')=>strval($this->history->latest),$this->text('nav.layers')=>$this->text('layers.archived',count($this->history->layers)),$this->settings['name']=>$this->website('layers/'))),
			empty($this->history->missing) ? strval(null) : $this->text('layers.missing').chr(32).implode(' , ',$this->history->missing),
			self::table(array($this->text('home.layer'),$this->text('layers.date'),$this->text('layers.source'),...array_map(fn(string $section) : string => $this->text('nav.'.$section),array_keys(History::SECTIONS))),$rows)
		));
	}
	public function layer(int $number) : string {
		$from = $this->changes($number);
		$layer = $this->history->layers[$number];
		$numbers = array_keys($this->history->layers);
		$index = array_search($number,$numbers,true);
		$facts = array();
		if(is_null($layer['date']) === false):
			$facts[$this->text('layers.date')] = $layer['date'];
		endif;
		if($this->source($layer) !== strval(null)):
			$facts[$this->text('layers.source')] = $this->source($layer);
		endif;
		if(empty($layer['files']) === false):
			$facts[$this->text('layers.files')] = implode(' , ',array_map(self::code(...),$layer['files']));
		endif;
		foreach(array('previous'=>$numbers[$index - 1] ?? null,'next'=>$numbers[$index + 1] ?? null) as $side => $other):
			if(is_null($other) === false):
				$facts[$this->text('doc.'.$side)] = $this->link($this->text('home.layer').chr(32).$other,$this->changes($other),$from);
			endif;
		endforeach;
		$facts[$this->settings['name']] = $this->website('layer/'.$number.chr(47));
		$blocks = array(
			$this->trail(array(array($this->text('nav.layers'),self::LAYERS),array($this->text('home.layer').chr(32).$number,null)),$from),
			'# '.$this->text('home.layer').chr(32).$number,
			is_null($layer['previous']) ? strval(null) : $this->text('layers.since',$layer['previous']),
			self::facts($facts),
			match(true){
				is_null($this->history->bridge($number)) === false => $this->text('layers.json',$this->history->bridge($number)),
				empty($this->history->clients($number)) === false => $this->text('layers.client').chr(32).self::escape(implode(' , ',$this->history->clients($number))),
				default => strval(null)
			}
		);
		$head = count($blocks);
		foreach(History::SECTIONS as $section => $kind):
			$counts = $this->counts($this->history->counts($number)[$section]);
			if($counts === strval(0)):
				continue;
			endif;
			$blocks []= '## '.$this->text('nav.'.$section).chr(32).self::code($counts);
			foreach(History::CHANGES as $change):
				$items = $layer['changes'][$section][$change];
				if(empty($items)):
					continue;
				endif;
				$blocks []= '### '.$this->text('layers.'.$change).chr(32).count($items);
				$lines = array();
				foreach($kind === Kind::TYPE ? array() : $items as $item):
					if($change === 'changed'):
						array_push($lines,'- '.strval($item['before']['text'] ?? null),'+ '.strval($item['after']['text'] ?? null));
					else:
						$lines []= self::SIGNS[$change].chr(32).strval($item['text'] ?? $item['name']);
					endif;
				endforeach;
				$names = array_column($items,'name');
				$known = array_values(array_filter($names,fn(string $name) : bool => $this->catalog->has($kind,$name)));
				$blocks []= empty($lines) ? implode(' , ',array_map(self::code(...),array_diff($names,$known))) : self::block($lines,'diff');
				$blocks []= $this->references($kind,$known,$from);
			endforeach;
		endforeach;
		if(count($blocks) === $head):
			$blocks []= $this->text('layers.same');
		endif;
		return self::page($blocks);
	}
	private function text(string $key,? int $number = null) : string {
		$text = $this->texts[$key] ?? throw new \LogicException('The text '.$key.' is not defined');
		return is_null($number) ? $text : str_replace('{n}',Layout::number($number),$text);
	}
	private function clip(string $text) : string {
		return mb_strlen($text) > self::CLIP ? rtrim(mb_substr($text,0,self::CLIP - 1)).'…' : $text;
	}
	private function changes(int $layer) : string {
		return 'layer/'.$layer.chr(47).self::FILE;
	}
	private function link(string $label,string $target,string $from) : string {
		return '['.$label.']('.str_repeat('../',substr_count($from,chr(47))).$target.')';
	}
	private function outside(string $address) : string {
		return '['.self::escape(preg_replace('~^https?://~',strval(null),$address)).']('.$address.')';
	}
	private function website(string $path) : string {
		return $this->outside($this->settings['url'].chr(47).$path);
	}
	private function reference(Kind $kind,string $name,string $from,? string $label = null) : string {
		return $this->link(self::code($label ?? $name),$this->file($kind,$name),$from);
	}
	private function references(Kind $kind,array $names,string $from) : string {
		return implode(' , ',array_map(fn(string $name) : string => $this->reference($kind,$name,$from),$names));
	}
	private function owner(Definition $constructor,string $from) : string {
		return (is_null($constructor->type) or $this->catalog->has(Kind::TYPE,$constructor->type) === false) ? self::code($constructor->result()) : $this->reference(Kind::TYPE,$constructor->type,$from);
	}
	private function trail(array $crumbs,string $from) : string {
		return implode(' / ',array_map(fn(array $crumb) : string => is_null($crumb[true]) ? self::escape($crumb[false]) : $this->link(self::escape($crumb[false]),$crumb[true],$from),array(array($this->text('nav.home'),self::FILE),...$crumbs)));
	}
	private function access(string $name) : string {
		$access = $this->descriptions->access($name);
		return is_null($access) ? strval(null) : $this->text('access.'.$access).($this->descriptions->business($name) ? ' , '.$this->text('access.business') : strval(null));
	}
	private function counts(array $counts) : string {
		$parts = array();
		foreach(self::SIGNS as $change => $sign):
			if(($counts[$change] ?? 0) > 0):
				$parts []= $sign.$counts[$change];
			endif;
		endforeach;
		return empty($parts) ? strval(0) : implode(chr(32),$parts);
	}
	private function source(array $layer) : string {
		$address = strval($layer['source']['url'] ?? null);
		if(preg_match('~^https://~',$address) === 0):
			return strval(null);
		endif;
		return '['.self::escape(strval($layer['source']['repository'] ?? parse_url($address,PHP_URL_HOST))).']('.$address.')';
	}
	private function describe(string $text,string $from,? string $self = null) : string {
		$markdown = strval(null);
		$cursor = 0;
		foreach($this->catalog->mentions($text,$self) as list($offset,$kind,$name)):
			$markdown .= self::escape(substr($text,$cursor,$offset - $cursor)).$this->link(self::escape($name),$this->file($kind,$name),$from);
			$cursor = $offset + strlen($name);
		endforeach;
		return $markdown.self::escape(substr($text,$cursor));
	}
	private function typed(string $text,Definition $definition,string $from) : string {
		$markdown = strval(null);
		$plain = strval(null);
		$cursor = 0;
		preg_match_all(Catalog::WORD,$text,$matches,PREG_OFFSET_CAPTURE);
		foreach($matches[false] as list($word,$offset)):
			$target = $this->catalog->resolve($word,$definition);
			$plain .= substr($text,$cursor,$offset - $cursor);
			$cursor = $offset + strlen($word);
			if(is_null($target) or $target[false] === 'core'):
				$plain .= $word;
			else:
				$markdown .= self::code($plain).$this->reference(Kind::from($target[false]),$target[true],$from,$word);
				$plain = strval(null);
			endif;
		endforeach;
		return $markdown.self::code($plain.substr($text,$cursor));
	}
	private function usage(array $keys,string $from) : array {
		$blocks = array();
		foreach(array('returned'=>Kind::METHOD,'accepted'=>Kind::METHOD,'contained'=>Kind::CONSTRUCTOR) as $relation => $kind):
			$names = array();
			foreach($keys as $key):
				$names = array_merge($names,$this->catalog->$relation[$key] ?? array());
			endforeach;
			$names = array_values(array_unique($names));
			if(empty($names) === false):
				$blocks []= '### '.$this->text('doc.'.$relation).chr(32).Layout::number(count($names));
				$blocks []= $this->references($kind,$names,$from);
			endif;
		endforeach;
		return empty($blocks) ? array() : array('## '.$this->text('doc.usage'),...$blocks);
	}
	private function timeline(Kind $kind,string $name,string $from) : array {
		$items = array();
		foreach(array_reverse($this->history->timeline($kind,$name)) as $entry):
			$items []= '* '.$this->link($this->text('home.layer').chr(32).$entry['layer'],$this->changes($entry['layer']),$from).' : '.$this->text('layers.'.$entry['change']);
		endforeach;
		return empty($items) ? array() : array('## '.$this->text('doc.history'),implode(chr(10),$items));
	}
}

?>