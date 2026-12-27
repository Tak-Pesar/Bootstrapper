<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

final class Pages extends Layout {
	private const int CLIP = 150;
	private const int FOLD = 40;
	private const array ICONS = array('method'=>'braces','type'=>'shapes','constructor'=>'box');

	public function name(string $name) : string {
		$position = strrpos($name,chr(46));
		return $position === false ? self::e($name) : '<span class="h-space">'.self::e(substr($name,0,$position + 1)).'</span>'.self::e(substr($name,$position + 1));
	}
	public function clip(string $text) : string {
		return mb_strlen($text) > self::CLIP ? rtrim(mb_substr($text,0,self::CLIP - 1)).'…' : $text;
	}
	public function describe(string $text,? string $self = null) : string {
		$html = strval(null);
		$cursor = 0;
		foreach($this->catalog->mentions($text,$self) as list($offset,$kind,$name)):
			$html .= self::e(substr($text,$cursor,$offset - $cursor)).'<a class="ref-inline" href="'.$this->url($this->catalog->path($kind,$name)).'">'.self::e($name).'</a>';
			$cursor = $offset + strlen($name);
		endforeach;
		return $html.self::e(substr($text,$cursor));
	}
	public function typed(string $text,Definition $definition) : string {
		$html = strval(null);
		$cursor = 0;
		preg_match_all(Catalog::WORD,$text,$matches,PREG_OFFSET_CAPTURE);
		foreach($matches[false] as list($word,$offset)):
			$target = $this->catalog->resolve($word,$definition);
			$html .= self::e(substr($text,$cursor,$offset - $cursor)).(is_null($target) ? '<span class="tl-var">'.self::e($word).'</span>' : '<a class="tl-type'.($target[false] === 'core' ? ' tl-core' : strval(null)).'" href="'.$this->target($target).'">'.self::e($word).'</a>');
			$cursor = $offset + strlen($word);
		endforeach;
		return $html.self::e(substr($text,$cursor));
	}
	public function plain(string $text,array $marks = array(),string $tag = 'ins') : string {
		$tokens = self::tokens($text);
		$parts = array();
		$result = false;
		foreach($tokens as $index => $token):
			if($index === 0 and preg_match('~^([A-Za-z0-9_.]+)(#[0-9a-fA-F]+)?$~',$token,$match)):
				$html = '<span class="tl-name">'.self::e($match[1]).'</span>'.(isset($match[2]) ? '<span class="tl-id">'.self::e($match[2]).'</span>' : strval(null));
			elseif($token === chr(61)):
				$html = '<span class="tl-op">=</span>';
				$result = true;
			elseif($result === false and preg_match('~^([A-Za-z0-9_]+):(.+)$~',$token,$match)):
				$html = '<span class="tl-param">'.self::e($match[1]).'</span><span class="tl-op">:</span><span class="tl-var">'.self::e($match[2]).'</span>';
			else:
				$html = '<span class="tl-var">'.self::e($token).'</span>';
			endif;
			if($index === 0 and isset($match[2]) and ($marks[$index] ?? null) === 'id'):
				$html = '<span class="tl-name">'.self::e($match[1]).'</span>'.chr(60).$tag.chr(62).'<span class="tl-id">'.self::e($match[2]).'</span></'.$tag.chr(62);
			elseif(array_key_exists($index,$marks)):
				$html = chr(60).$tag.chr(62).$html.'</'.$tag.chr(62);
			endif;
			$parts []= $html;
		endforeach;
		return implode(chr(32),$parts);
	}
	public function signature(Definition $definition) : array {
		$declaration = $definition->declaration;
		$raw = $declaration->text;
		preg_match('~^'.preg_quote($definition->name,chr(126)).'(#[0-9a-fA-F]+)?~',$raw,$match);
		$head = $definition->name.($match[1] ?? strval(null));
		$plain = array($head);
		$parts = array('<span class="tl-name">'.self::e($definition->name).'</span>'.(isset($match[1]) ? '<span class="tl-id">'.self::e($match[1]).'</span>' : strval(null)));
		foreach($declaration->variables as $variable => $type):
			$plain []= chr(123).$variable.chr(58).$type->text.chr(125);
			$parts []= '<span class="tl-arg"><span class="tl-op">{</span><span class="tl-var">'.self::e(strval($variable)).'</span><span class="tl-op">:</span><span class="tl-var">'.self::e($type->text).'</span><span class="tl-op">}</span></span>';
		endforeach;
		foreach($definition->arguments as $argument):
			$plain []= $argument->name.chr(58).$argument->text;
			$parts []= '<span class="tl-arg"><span class="tl-param">'.self::e($argument->name).'</span><span class="tl-op">:</span>'.($argument->prefix === strval(null) ? strval(null) : '<span class="tl-flag">'.self::e($argument->prefix).'</span>').$this->typed($argument->type,$definition).'</span>';
		endforeach;
		$plain []= '= '.$definition->result().chr(59);
		$parts []= '<span class="tl-result"><span class="tl-op">=</span> '.$this->typed($definition->result(),$definition).'<span class="tl-op">;</span></span>';
		$plain = implode(chr(32),$plain);
		if($plain !== implode(chr(32),self::tokens($raw))):
			return array('<span class="line" data-raw="'.self::e($raw).'">'.$this->plain($raw).'</span>',false);
		endif;
		return array('<span class="line"'.($plain === $raw ? strval(null) : ' data-raw="'.self::e($raw).chr(34)).chr(62).implode(chr(32),$parts).'</span>',count($parts) > 4);
	}
	public function code(array $lines,bool $pretty = false,bool $toggle = false) : string {
		$button = $toggle ? '<button class="code-source" type="button" data-code-layout aria-pressed="'.($pretty ? 'true' : 'false').chr(34).$this->label('labels.layout').chr(62).$this->icon('wrap-text').'</button>' : strval(null);
		return '<figure class="code'.($pretty ? ' is-pretty' : strval(null)).'" dir="ltr"><figcaption class="code-head"><span class="code-title">TL</span><span class="code-actions">'.$button.'<button class="code-copy" type="button" data-copy>'.$this->icon('copy').$this->icon('check').$this->t('labels.copy').'</button></span></figcaption><pre tabindex="0"><code>'.implode($lines).'</code></pre></figure>';
	}
	public function access(string $name,Kind $kind = Kind::METHOD,bool $short = false) : array {
		$access = $kind === Kind::METHOD ? $this->descriptions->access($name) : null;
		if(is_null($access)):
			return array();
		endif;
		$icons = implode(array_map($this->icon(...),array('users'=>array('user'),'bots'=>array('bot'),'both'=>array('user','bot'))[$access]));
		if($short):
			return array('<span class="def-access"'.$this->label('access.'.$access,'title').$this->label('access.'.$access).chr(62).$icons.'</span>');
		endif;
		$badges = array('<span class="badge badge-access badge-access-'.$access.'">'.$icons.$this->t('access.'.$access).'</span>');
		if($this->descriptions->business($name)):
			$badges []= '<span class="badge badge-soft">'.$this->icon('briefcase-business').$this->t('access.business').'</span>';
		endif;
		return $badges;
	}
	public function row(Kind $kind,string $name,bool $id = false) : string {
		$description = $this->descriptions->of($kind,$name);
		$meta = match($kind){
			Kind::METHOD => self::e($id ? chr(35).$this->catalog->methods[$name]->hex() : $this->catalog->methods[$name]->result()),
			Kind::CONSTRUCTOR => self::e($id ? chr(35).$this->catalog->constructors[$name]->hex() : strval($this->catalog->constructors[$name]->type)),
			Kind::TYPE => self::number(count($this->catalog->types[$name]))
		};
		$access = $kind === Kind::METHOD ? $this->descriptions->access($name) : null;
		return '<li'.(is_null($access) ? strval(null) : ' data-access="'.$access.chr(34)).'><a class="def" href="'.$this->url($this->catalog->path($kind,$name)).'"><span class="def-name">'.$this->name($name).'</span><span class="def-desc">'.self::e($this->clip($description)).'</span><span class="def-meta">'.implode($this->access($name,$kind,true)).$meta.'</span></a></li>';
	}
	public function references(array $targets) : string {
		$items = array_map(fn(array $target) : string => '<a class="ref" href="'.$this->target($target).'">'.self::e($target[true]).'</a>',$targets);
		if(count($items) <= self::FOLD):
			return '<div class="refs">'.implode($items).'</div>';
		endif;
		return '<div class="refs">'.implode(array_slice($items,0,self::FOLD)).'</div><details class="more"><summary>'.$this->t('doc.showall',count($items)).$this->icon('chevron-down','chevron').'</summary><div class="refs">'.implode(array_slice($items,self::FOLD)).'</div></details>';
	}
	public function definition(Definition $definition) : array {
		$kind = $definition->kind;
		$name = $definition->name;
		$self = $kind->value.chr(58).$name;
		$description = $this->descriptions->of($kind,$name);
		$sections = array();
		$contents = array();
		$section = function(string $id,string $title,string $body,? int $count = null) use(& $sections,& $contents) : void {
			$sections []= '<section id="'.$id.'"><h2>'.$this->t($title).(is_null($count) ? strval(null) : '<span class="count" dir="ltr">'.self::number($count).'</span>').'</h2>'.$body.'</section>';
			$contents []= array($id,$this->t($title));
		};
		list($line,$pretty) = $this->signature($definition);
		$section('signature','doc.signature',$this->code(array($line),$pretty,true));
		if(empty($definition->arguments) === false):
			$rows = array();
			foreach($definition->arguments as $argument):
				$presence = $argument->presence();
				$chip = '<span class="chip chip-'.$presence.chr(34).(is_null($argument->bit) ? strval(null) : ' title="'.$argument->mask().chr(34)).chr(62).$this->t('param.'.$presence).(is_null($argument->flag) ? strval(null) : '<code dir="ltr">'.self::e($argument->flag.chr(46).$argument->bit).'</code>').'</span>';
				$text = $this->descriptions->parameter($kind,$name,$argument->name);
				$rows []= '<tr id="p-'.self::e($argument->name).'"><td><code class="p-name" dir="ltr">'.self::e($argument->name).'</code></td><td><code class="p-type" dir="ltr">'.$this->typed($argument->type,$definition).'</code></td><td>'.$chip.'</td><td dir="ltr">'.($text === strval(null) ? '<span class="muted">—</span>' : $this->describe($text,$self)).'</td></tr>';
			endforeach;
			$section('parameters','doc.parameters','<div class="table-wrap"><table class="table table-params"><thead><tr><th>'.$this->t('param.name').'</th><th>'.$this->t('param.type').'</th><th>'.$this->t('param.presence').'</th><th>'.$this->t('param.description').'</th></tr></thead><tbody>'.implode($rows).'</tbody></table></div>',count($definition->arguments));
		endif;
		$type = $definition->type;
		$known = (is_null($type) === false and $this->catalog->has(Kind::TYPE,$type));
		if($kind === Kind::METHOD):
			$body = '<p class="result"><code dir="ltr">'.$this->typed($definition->result(),$definition).'</code></p>';
			if($known):
				$body .= '<p class="hint">'.$this->t('doc.possible').'</p>'.$this->references(array_map(fn(Definition $constructor) : array => array('constructor',$constructor->name),$this->catalog->types[$type]));
			endif;
			$section('result','doc.result',$body);
		elseif($known):
			$siblings = array_values(array_filter($this->catalog->types[$type],fn(Definition $constructor) : bool => $constructor->name !== $name));
			$body = '<p class="result"><code dir="ltr"><a class="tl-type" href="'.$this->url($this->catalog->path(Kind::TYPE,$type)).'">'.self::e($type).'</a></code></p>';
			if(empty($siblings) === false):
				$body .= '<p class="hint">'.$this->t('doc.siblings').'</p>'.$this->references(array_map(fn(Definition $constructor) : array => array('constructor',$constructor->name),$siblings));
			endif;
			$section('type','doc.type',$body);
		endif;
		$errors = $kind === Kind::METHOD ? $this->descriptions->errors($name) : array();
		if(empty($errors) === false):
			$rows = array();
			foreach($errors as $error):
				$rows []= '<tr><td><span class="status status-'.intdiv($error['code'],100).'" dir="ltr">'.$error['code'].'</span></td><td><code class="p-name" dir="ltr">'.self::e($error['name']).'</code></td><td dir="ltr">'.$this->describe($error['description'],$self).'</td></tr>';
			endforeach;
			$section('errors','doc.errors','<div class="table-wrap"><table class="table table-errors"><thead><tr><th>'.$this->t('error.code').'</th><th>'.$this->t('error.name').'</th><th>'.$this->t('param.description').'</th></tr></thead><tbody>'.implode($rows).'</tbody></table></div>',count($errors));
		endif;
		if(empty($definition->versions) === false):
			$items = array();
			foreach($definition->versions as $version):
				$items []= '<li><span class="badge badge-soft" dir="ltr">Layer '.$version->layer.'</span>'.$this->code(array(current($this->signature($version)))).'</li>';
			endforeach;
			$section('versions','doc.versions','<ul class="versions">'.implode($items).'</ul>',count($definition->versions));
		endif;
		$usage = $this->usage($kind === Kind::CONSTRUCTOR ? array('constructor:'.$name) : array());
		if($usage !== strval(null)):
			$section('usage','doc.usage',$usage);
		endif;
		$related = $this->catalog->related($definition);
		if(empty($related) === false):
			$section('related','doc.related','<ul class="def-list">'.implode(array_map(fn(string $other) : string => $this->row($kind,$other),$related)).'</ul>');
		endif;
		$timeline = $this->timeline($kind,$name);
		if($timeline !== strval(null)):
			$section('history','doc.history',$timeline);
		endif;
		$badges = array('<span class="badge badge-'.$kind->value.'">'.$this->icon(self::ICONS[$kind->value]).$this->t('kind.'.$kind->value).'</span>','<span class="badge badge-soft">'.$this->t('schema.'.$definition->schema()).'</span>');
		$since = array_find(array_reverse($this->history->timeline($kind,$name)),fn(array $entry) : bool => $entry['change'] === 'added');
		if($definition->source !== $this->catalog->primary and $definition->layer > 0):
			$badges []= '<span class="badge badge-soft" dir="ltr">Layer '.$definition->layer.'</span>';
		elseif($definition->source === $this->catalog->primary and is_null($since) === false):
			$badges []= '<a class="badge badge-soft" href="'.$this->url('layer/'.$since['layer'].chr(47).chr(35).$kind->plural().chr(45).self::e($name)).'">'.$this->t('doc.since',$since['layer']).'</a>';
		endif;
		array_push($badges,...$this->access($name,$kind));
		$facts = array(
			$this->fact('doc.id',chr(35).$definition->hex(),copy : $definition->hex()),
			$this->fact('doc.name',self::e($name),copy : self::e($name))
		);
		if($definition->source === $this->catalog->primary):
			$facts []= $this->fact('doc.official',$this->official(),link : $this->settings['telegram'].chr(47).$kind->value.chr(47).self::e($name));
		endif;
		$head = $this->head(array('<div class="badges">'.implode($badges).'</div>','<h1 dir="ltr">'.$this->name($name).'</h1>',$this->lead($description,$self),'<div class="facts">'.implode($facts).'</div>'));
		$page = array(
			'path'=>$this->catalog->path($kind,$name),
			'title'=>$name,
			'description'=>$this->summary($description,$definition->text()),
			'nav'=>'space:'.$definition->group,
			'tab'=>$kind->plural(),
			'crumbs'=>array(array($this->t('nav.'.$kind->plural()),$kind->plural().chr(47)),array($this->ltr($definition->group),$this->space($definition->group)),array($this->ltr($definition->short()),null))
		);
		$page['html'] = $this->main($page,$head.implode($sections).$this->pager($kind,$definition->group,$name),$contents);
		return $page;
	}
	public function type(string $name) : array {
		$constructors = $this->catalog->types[$name];
		$group = $this->catalog->group(Kind::TYPE,$name);
		$self = 'type:'.$name;
		$description = $this->descriptions->of(Kind::TYPE,$name);
		$sections = array();
		$contents = array();
		$section = function(string $id,string $title,string $body,? int $count = null) use(& $sections,& $contents) : void {
			$sections []= '<section id="'.$id.'"><h2>'.$this->t($title).(is_null($count) ? strval(null) : '<span class="count" dir="ltr">'.self::number($count).'</span>').'</h2>'.$body.'</section>';
			$contents []= array($id,$this->t($title));
		};
		$section('constructors','doc.constructors','<ul class="def-list">'.implode(array_map(fn(Definition $constructor) : string => $this->row(Kind::CONSTRUCTOR,$constructor->name,true),$constructors)).'</ul>',count($constructors));
		$section('signature','doc.signature',$this->code(array_map(fn(Definition $constructor) : string => current($this->signature($constructor)),$constructors)));
		$usage = $this->usage(array($self));
		if($usage !== strval(null)):
			$section('usage','doc.usage',$usage);
		endif;
		$timeline = $this->timeline(Kind::TYPE,$name);
		if($timeline !== strval(null)):
			$section('history','doc.history',$timeline);
		endif;
		$schema = $this->catalog->schema(Kind::TYPE,$name);
		$facts = array($this->fact('doc.name',self::e($name),copy : self::e($name)));
		if($schema === basename($this->catalog->primary,'.tl')):
			$facts []= $this->fact('doc.official',$this->official(),link : $this->settings['telegram'].'/type/'.self::e($name));
		endif;
		$head = $this->head(array(
			'<div class="badges"><span class="badge badge-type">'.$this->icon('shapes').$this->t('kind.type').'</span><span class="badge badge-soft">'.$this->t('schema.'.$schema).'</span></div>',
			'<h1 dir="ltr">'.$this->name($name).'</h1>',
			$this->lead($description,$self),
			'<div class="facts">'.implode($facts).'</div>'
		));
		$short = str_contains($name,chr(46)) ? substr($name,strrpos($name,chr(46)) + 1) : $name;
		$page = array(
			'path'=>$this->catalog->path(Kind::TYPE,$name),
			'title'=>$name,
			'description'=>$this->summary($description,$name.' : '.implode(' , ',array_map(fn(Definition $constructor) : string => $constructor->name,$constructors))),
			'nav'=>'space:'.$group,
			'tab'=>'types',
			'crumbs'=>array(array($this->t('nav.types'),'types/'),array($this->ltr($group),$this->space($group)),array($this->ltr($short),null))
		);
		$page['html'] = $this->main($page,$head.implode($sections).$this->pager(Kind::TYPE,$group,$name),$contents);
		return $page;
	}
	public function listing(Kind $kind) : array {
		$plural = $kind->plural();
		$sections = array();
		$contents = array();
		$jumps = array();
		foreach($this->catalog->groups as $group => $kinds):
			$names = $kinds[$kind->value];
			if(empty($names) === false):
				$group = strval($group);
				$sections []= $this->group($kind,$group,$names,'<a href="'.$this->url($this->space($group)).'" dir="ltr">'.self::e($group).'</a>',$group);
				$contents []= array($group,$this->ltr($group));
				$jumps []= '<a class="ref" href="#'.self::e($group).'">'.self::e($group).'<span class="ref-count">'.count($names).'</span></a>';
			endif;
		endforeach;
		$total = count($this->catalog->table($kind));
		$head = $this->head(array('<h1>'.$this->t('nav.'.$plural).'</h1>','<p class="lead">'.$this->t('list.'.$plural,$total).'</p>'));
		$page = array('path'=>$plural.chr(47),'title'=>$this->text('nav.'.$plural),'description'=>$this->text('list.'.$plural,$total),'nav'=>$plural,'tab'=>$plural,'crumbs'=>array(array($this->t('nav.home'),strval(null)),array($this->t('nav.'.$plural),null)));
		$page['html'] = $this->main($page,$head.$this->filter($kind === Kind::METHOD ? array_map(strval(...),array_keys($this->catalog->methods)) : array()).'<div class="refs jumps">'.implode($jumps).'</div>'.implode($sections).$this->empty(),$contents);
		return $page;
	}
	public function spaces(string $group) : array {
		$kinds = $this->catalog->groups[$group];
		$sections = array();
		$contents = array();
		$counts = array();
		foreach(array(Kind::METHOD,Kind::TYPE,Kind::CONSTRUCTOR) as $kind):
			if(empty($kinds[$kind->value]) === false):
				$sections []= $this->group($kind,$group,$kinds[$kind->value],$this->t('nav.'.$kind->plural()),$kind->plural());
				$contents []= array($kind->plural(),$this->t('nav.'.$kind->plural()));
				$counts []= '<a class="badge badge-soft" href="#'.$kind->plural().'">'.$this->t('count.'.$kind->plural(),count($kinds[$kind->value])).'</a>';
			endif;
		endforeach;
		$head = $this->head(array('<div class="badges"><span class="badge badge-space">'.$this->icon('package').$this->t('kind.namespace').'</span></div>','<h1 dir="ltr">'.self::e($group).'</h1>','<div class="badges">'.implode($counts).'</div>'));
		$page = array('path'=>$this->space($group),'title'=>$group,'description'=>str_replace('{name}',$group,$this->text('space.description')),'nav'=>'space:'.$group,'tab'=>null,'crumbs'=>array(array($this->t('nav.home'),strval(null)),array($this->t('nav.spaces'),null),array($this->ltr($group),null)));
		$page['html'] = $this->main($page,$head.$this->filter($kinds[Kind::METHOD->value]).implode($sections).$this->empty(),$contents);
		return $page;
	}
	public function home() : array {
		$layer = $this->catalog->layer();
		$stats = array(array('layers/',strval($layer),'home.layer'),array('methods/',self::number(count($this->catalog->methods)),'nav.methods'),array('types/',self::number(count($this->catalog->types)),'nav.types'),array('constructors/',self::number(count($this->catalog->constructors)),'nav.constructors'));
		$cards = array(array('methods/','braces','nav.methods','home.methods'),array('types/','shapes','nav.types','home.types'),array('constructors/','box','nav.constructors','home.constructors'),array('core/','binary','nav.core','home.core'),array('layers/','history','nav.layers','home.layers'),array('schema/','file-code-2','nav.schema','home.schema'));
		$spaces = array();
		foreach($this->catalog->groups as $group => $kinds):
			$parts = array();
			foreach(array(Kind::METHOD,Kind::TYPE,Kind::CONSTRUCTOR) as $kind):
				if(empty($kinds[$kind->value]) === false):
					$parts []= $this->t('count.'.$kind->plural(),count($kinds[$kind->value]));
				endif;
			endforeach;
			$spaces []= '<li><a class="space" href="'.$this->url($this->space(strval($group))).'"><span class="space-name" dir="ltr">'.$this->icon('package').self::e(strval($group)).'</span><span class="space-counts">'.implode('<i></i>',$parts).'</span></a></li>';
		endforeach;
		$latest = strval(null);
		if(empty($this->history->layers) === false):
			$number = intval(array_key_last($this->history->layers));
			$latest = '<section class="home-section"><h2>'.$this->t('home.latest').'</h2><a class="card card-layer" href="'.$this->url('layer/'.$number.chr(47)).'"><span class="pill pill-version" dir="ltr">Layer '.$number.'</span>'.$this->summaryCounts($number).$this->icon('arrow-right','flip').'</a></section>';
		endif;
		$body = implode(array(
			'<section class="hero">',
			'<img class="hero-mark" src="'.$this->url('assets/images/logo.svg').'" width="72" height="72" alt="">',
			'<p class="eyebrow">'.$this->t('home.eyebrow').'</p>',
			'<h1>'.$this->t('home.title').'</h1>',
			'<p class="lead">'.$this->t('home.lead').'</p>',
			'<button class="hero-search" type="button" data-search aria-haspopup="dialog">'.$this->icon('search').'<span>'.$this->t('home.search',$this->catalog->count()).'</span><kbd dir="ltr"><span data-modifier>Ctrl</span> K</kbd></button>',
			'<ul class="stats">'.implode(array_map(fn(array $stat) : string => '<li><a class="stat" href="'.$this->url($stat[0]).'"><b dir="ltr">'.$stat[1].'</b>'.$this->t($stat[2]).'</a></li>',$stats)).'</ul>',
			'</section>',
			'<section class="home-section"><h2>'.$this->t('nav.browse').'</h2><ul class="cards">'.implode(array_map(fn(array $card) : string => '<li><a class="card" href="'.$this->url($card[0]).'"><span class="tile">'.$this->icon($card[1]).'</span><span class="card-text"><b>'.$this->t($card[2]).'</b><span>'.$this->t($card[3]).'</span></span></a></li>',$cards)).'</ul></section>',
			$latest,
			'<section class="home-section"><h2>'.$this->t('nav.spaces').'<span class="count" dir="ltr">'.count($this->catalog->groups).'</span></h2><ul class="spaces">'.implode($spaces).'</ul></section>'
		));
		$page = array('path'=>strval(null),'title'=>$this->settings['name'],'nav'=>'home','tab'=>null,'class'=>'content-home');
		$page['html'] = $this->main($page,$body);
		return $page;
	}
	public function core() : array {
		$rows = array();
		$order = array('flags'=>chr(35),'int'=>'int','long'=>'long','double'=>'double','int128'=>'int128','int256'=>'int256','int512'=>'int512','string'=>'string','bytes'=>'bytes','true'=>'true','vector'=>'Vector<t>','Object'=>'Object');
		foreach($order as $key => $label):
			$count = intval($this->catalog->core[$key] ?? 0);
			if($count > 0):
				$rows []= '<tr id="'.$key.'"><td><code class="p-name" dir="ltr">'.self::e($label).'</code></td><td>'.$this->t('core.'.$key).'</td><td dir="ltr">'.self::number($count).'</td></tr>';
			endif;
		endforeach;
		$lines = array_map(fn(array $builtin) : string => '<span class="line">'.$this->plain($builtin['text']).'</span>',$this->catalog->builtins);
		$body = $this->head(array('<h1>'.$this->t('nav.core').'</h1>','<p class="lead">'.$this->t('core.lead').'</p>'));
		$body .= '<section id="types"><h2>'.$this->t('core.types').'</h2><div class="table-wrap"><table class="table table-core"><thead><tr><th>'.$this->t('param.type').'</th><th>'.$this->t('param.description').'</th><th>'.$this->t('core.uses').'</th></tr></thead><tbody>'.implode($rows).'</tbody></table></div></section>';
		$contents = array(array('types',$this->t('core.types')));
		if(empty($lines) === false):
			$body .= '<section id="builtins"><h2>'.$this->t('core.builtins').'<span class="count" dir="ltr">'.count($lines).'</span></h2><p class="hint">'.$this->t('core.declared').'</p>'.$this->code($lines).'</section>';
			$contents []= array('builtins',$this->t('core.builtins'));
		endif;
		$page = array('path'=>'core/','title'=>$this->text('nav.core'),'description'=>$this->text('core.lead'),'nav'=>'core','tab'=>null,'crumbs'=>array(array($this->t('nav.home'),strval(null)),array($this->t('nav.core'),null)));
		$page['html'] = $this->main($page,$body,$contents);
		return $page;
	}
	public function files() : array {
		$rows = array();
		foreach($this->catalog->sources as $source => $information):
			$layers = count($information['layers']) > 1 ? current($information['layers']).' – '.end($information['layers']) : ($information['layer'] > 0 ? strval($information['layer']) : '—');
			$rows []= '<tr>'.implode(array(
				'<td><a class="file" href="'.$this->url('schema/'.$source).'" download dir="ltr">'.$this->icon('download').self::e(strval($source)).'</a></td>',
				'<td>'.$this->t('schema.'.basename(strval($source),'.tl')).'</td>',
				'<td dir="ltr">'.$layers.'</td>',
				'<td dir="ltr">'.self::number($information['declarations']).'</td>',
				'<td dir="ltr">'.self::number(strlen($information['content'])).'</td>',
				'<td><code class="digest" dir="ltr">'.hash('sha256',$information['content']).'</code></td>'
			)).'</tr>';
		endforeach;
		$body = $this->head(array('<h1>'.$this->t('nav.schema').'</h1>','<p class="lead">'.$this->t('files.lead').'</p>'));
		$body .= '<section id="files"><div class="table-wrap"><table class="table table-files"><thead><tr><th>'.$this->t('files.file').'</th><th>'.$this->t('files.schema').'</th><th>'.$this->t('home.layer').'</th><th>'.$this->t('files.declarations').'</th><th>'.$this->t('files.bytes').'</th><th>SHA-256</th></tr></thead><tbody>'.implode($rows).'</tbody></table></div></section>';
		$body .= '<section id="json"><h2>JSON</h2><p class="hint">'.$this->t('files.json').'</p><div class="refs">'.implode(array_map(fn(string $source) : string => '<a class="ref" href="'.$this->url('schema/'.basename($source,'.tl').'.json').'" download>'.self::e(basename($source,'.tl')).'.json</a>',array_map(strval(...),array_keys($this->catalog->sources)))).'</div></section>';
		$page = array('path'=>'schema/','title'=>$this->text('nav.schema'),'description'=>$this->text('files.lead'),'nav'=>'schema','tab'=>null,'crumbs'=>array(array($this->t('nav.home'),strval(null)),array($this->t('nav.schema'),null)));
		$page['html'] = $this->main($page,$body);
		return $page;
	}
	public function layers() : array {
		$items = array();
		foreach(array_reverse($this->history->layers,true) as $number => $layer):
			$items []= '<li><a class="layer-row" href="'.$this->url('layer/'.$number.chr(47)).'"><span class="pill '.($number === $this->catalog->layer() ? 'pill-version' : 'pill-soft').'" dir="ltr">Layer '.$number.'</span><span class="layer-date" dir="ltr">'.self::e(strval($layer['date'])).'</span>'.$this->summaryCounts($number).$this->icon('chevron-right','flip').'</a></li>';
		endforeach;
		$body = $this->head(array(
			'<h1>'.$this->t('layers.title').'</h1>',
			'<p class="lead">'.$this->t('layers.lead').'</p>',
			'<div class="badges"><span class="badge badge-soft" dir="ltr">Layer '.$this->catalog->layer().'</span>'.(empty($items) ? strval(null) : '<span class="badge badge-soft">'.$this->t('layers.archived',count($items)).'</span>').'</div>'
		));
		if(empty($items)):
			$body .= '<p class="notice">'.$this->icon('info').$this->t('layers.none').'</p>';
		else:
			$body .= (count($items) > 1 ? '<section class="compare-box"><h2>'.$this->t('compare.title').'</h2>'.$this->picker().'</section>' : strval(null)).$this->filter().'<ul class="layer-list" data-filter-list>'.implode($items).'</ul>'.$this->empty();
			if(empty($this->history->missing) === false):
				$body .= '<p class="notice">'.$this->icon('info').'<span>'.$this->t('layers.missing').' <span dir="ltr">'.implode(' , ',$this->history->missing).'</span></span></p>';
			endif;
		endif;
		$page = array('path'=>'layers/','title'=>$this->text('layers.title'),'description'=>$this->text('layers.lead'),'nav'=>'layers','tab'=>'layers','crumbs'=>array(array($this->t('nav.home'),strval(null)),array($this->t('nav.layers'),null)));
		$page['html'] = $this->main($page,$body);
		return $page;
	}
	public function picker() : string {
		$numbers = array_reverse(array_keys($this->history->layers));
		$options = fn(int $chosen) : string => implode(array_map(fn(int $number) : string => '<option value="'.$number.chr(34).($number === $chosen ? ' selected' : strval(null)).'>Layer '.$number.(is_null($this->history->layers[$number]['date']) ? strval(null) : ' , '.self::e($this->history->layers[$number]['date'])).'</option>',$numbers));
		return implode(array(
			'<form class="compare" action="'.$this->url('compare/').'" method="get" data-compare-form>',
			'<label class="compare-field"><span class="compare-label">'.$this->t('compare.from').'</span><select name="from" dir="ltr">'.$options($numbers[1] ?? $numbers[0]).'</select></label>',
			'<label class="compare-field"><span class="compare-label">'.$this->t('compare.to').'</span><select name="to" dir="ltr">'.$options($numbers[0]).'</select></label>',
			'<button class="compare-go" type="submit">'.$this->icon('git-compare-arrows').$this->t('compare.go').'</button>',
			'</form>'
		));
	}
	public function compare() : array {
		$body = $this->head(array('<div class="badges"><span class="badge badge-space">'.$this->icon('git-compare-arrows').$this->t('kind.compare').'</span></div>','<h1>'.$this->t('compare.title').'</h1>','<p class="lead">'.$this->t('compare.lead').'</p>'));
		if(count($this->history->layers) < 2):
			$body .= '<p class="notice">'.$this->icon('info').$this->t('layers.none').'</p>';
		else:
			$body .= $this->picker().'<div class="compare-result" data-compare aria-live="polite"><p class="notice">'.$this->icon('info').$this->t('compare.loading').'</p></div><noscript><p class="notice">'.self::e($this->text('compare.script')).'</p></noscript>';
		endif;
		$page = array('path'=>'compare/','title'=>$this->text('compare.title'),'description'=>$this->text('compare.lead'),'nav'=>'compare','tab'=>'layers','crumbs'=>array(array($this->t('nav.layers'),'layers/'),array($this->t('compare.title'),null)));
		$page['html'] = $this->main($page,$body);
		return $page;
	}
	public function layer(int $number) : array {
		$layer = $this->history->layers[$number];
		$numbers = array_keys($this->history->layers);
		$index = array_search($number,$numbers,true);
		$sections = array();
		$contents = array();
		foreach(History::SECTIONS as $section => $kind):
			$blocks = array();
			foreach(History::CHANGES as $change):
				$items = $layer['changes'][$section][$change];
				if(empty($items)):
					continue;
				endif;
				$rows = array();
				foreach($items as $item):
					$name = $item['name'];
					$link = $this->catalog->has($kind,$name) ? '<a class="change-name" href="'.$this->url($this->catalog->path($kind,$name)).'" dir="ltr">'.$this->name($name).'</a>' : '<span class="change-name" dir="ltr">'.$this->name($name).'</span>';
					if($kind === Kind::TYPE):
						$rows []= '<li class="change" id="'.$section.chr(45).self::e($name).'">'.$link.'</li>';
					elseif($change === 'changed'):
						$before = strval($item['before']['text'] ?? null);
						$after = strval($item['after']['text'] ?? null);
						list($removed,$added) = self::difference(self::tokens($before),self::tokens($after));
						if(isset($removed[0],$added[0]) and strtok($before,'# ') === strtok($after,'# ')):
							$removed[0] = $added[0] = 'id';
						endif;
						$rows []= '<li class="change" id="'.$section.chr(45).self::e($name).'">'.$link.'<pre class="change-code" dir="ltr"><code><span class="line line-removed">'.$this->plain($before,$removed,'del').'</span><span class="line line-added">'.$this->plain($after,$added,'ins').'</span></code></pre></li>';
					else:
						$rows []= '<li class="change" id="'.$section.chr(45).self::e($name).'">'.$link.'<pre class="change-code" dir="ltr"><code><span class="line">'.$this->plain(strval($item['text'] ?? $name)).'</span></code></pre></li>';
					endif;
				endforeach;
				$blocks []= '<h3 class="change-title change-'.$change.'">'.$this->icon(array('added'=>'plus','changed'=>'pen-line','removed'=>'minus')[$change]).$this->t('layers.'.$change).'<span class="count" dir="ltr">'.count($items).'</span></h3><ul class="changes'.($kind === Kind::TYPE ? ' changes-types' : strval(null)).' changes-'.$change.'">'.implode($rows).'</ul>';
			endforeach;
			if(empty($blocks) === false):
				$sections []= '<section id="'.$section.'"><h2>'.$this->t('nav.'.$section).'</h2>'.implode($blocks).'</section>';
				$contents []= array($section,$this->t('nav.'.$section));
			endif;
		endforeach;
		$facts = array();
		if(is_null($layer['date']) === false):
			$facts []= $this->fact('layers.date',self::e($layer['date']));
		endif;
		$address = strval($layer['source']['url'] ?? null);
		if(preg_match('~^https://~',$address)):
			$facts []= $this->fact('layers.source',self::e(strval($layer['source']['repository'] ?? parse_url($address,PHP_URL_HOST))).(isset($layer['source']['commit']) ? chr(64).self::e(substr($layer['source']['commit'],0,10)) : strval(null)),link : self::e($address));
		endif;
		if(empty($layer['files']) === false):
			$facts []= $this->fact('layers.files',self::e(implode(' , ',$layer['files'])));
		endif;
		$pager = fn(? int $other) : ? array => is_null($other) ? null : array('layer/'.$other.chr(47),'Layer '.$other);
		$badges = array('<span class="badge badge-space">'.$this->icon('history').$this->t('kind.layer').'</span>');
		if(is_null($layer['previous']) === false):
			$badges []= '<a class="badge badge-soft" href="'.$this->url('layer/'.$layer['previous'].chr(47)).'">'.$this->t('layers.since',$layer['previous']).'</a>';
			$badges []= '<a class="badge badge-soft" href="'.$this->url('compare/?from='.$layer['previous'].'&amp;to='.$number).'">'.$this->icon('git-compare-arrows').$this->t('compare.other').'</a>';
		endif;
		$head = $this->head(array(
			'<div class="badges">'.implode($badges).'</div>',
			'<h1 dir="ltr">Layer '.$number.'</h1>',
			'<div class="layer-summary">'.$this->summaryCounts($number).'</div>',
			empty($facts) ? strval(null) : '<div class="facts">'.implode($facts).'</div>'
		));
		$origin = $this->history->layers[$layer['previous'] ?? 0]['source']['repository'] ?? null;
		if(is_null($origin) === false and isset($layer['source']['repository']) and $origin !== $layer['source']['repository']):
			$head .= '<p class="notice">'.$this->icon('info').'<span>'.$this->t('layers.client').' <span dir="ltr">'.self::e($origin).' , '.self::e($layer['source']['repository']).'</span></span></p>';
		endif;
		$body = $head.(empty($sections) ? '<p class="notice">'.$this->icon('info').$this->t('layers.same').'</p>' : implode($sections)).$this->pagers($pager($numbers[$index - 1] ?? null),$pager($numbers[$index + 1] ?? null));
		$page = array(
			'path'=>'layer/'.$number.chr(47),
			'title'=>'Layer '.$number,
			'description'=>str_replace('{n}',strval($number),$this->text('layers.description')),
			'nav'=>'layers',
			'tab'=>'layers',
			'crumbs'=>array(array($this->t('nav.layers'),'layers/'),array($this->ltr('Layer '.$number),null))
		);
		$page['html'] = $this->main($page,$body,$contents);
		return $page;
	}
	public function missing() : array {
		$body = implode(array(
			'<div class="error-page">',
			'<img src="'.$this->url('assets/images/leaf.svg').'" width="132" height="132" alt="">',
			'<p class="error-code" dir="ltr">404</p>',
			'<h1 class="error-title">'.$this->t('missing.title').'</h1>',
			'<p class="error-text">'.$this->t('missing.text').'</p>',
			'<div class="error-suggest" data-suggest hidden><p class="hint">'.$this->t('missing.suggest').'</p><ul class="def-list"></ul></div>',
			'<div class="error-actions">',
			'<a class="button button-primary" href="'.$this->url().'">'.$this->icon('house').$this->t('missing.home').'</a>',
			'<button class="button button-ghost" type="button" data-search>'.$this->icon('search').$this->t('search.label').'</button>',
			'</div>',
			'</div>'
		));
		$page = array('path'=>'404.html','file'=>'404.html','title'=>'404','nav'=>null,'tab'=>null,'error'=>true,'class'=>'content-error');
		$page['html'] = $this->main($page,$body);
		return $page;
	}
	static public function tokens(string $text) : array {
		return array_values(array_filter(preg_split('~\s+~',trim($text)),fn(string $token) : bool => $token !== strval(null)));
	}
	static public function difference(array $before,array $after) : array {
		$rows = count($before);
		$columns = count($after);
		$table = array_fill(0,$rows + 1,array_fill(0,$columns + 1,0));
		for($row = $rows - 1;$row >= 0;$row--):
			for($column = $columns - 1;$column >= 0;$column--):
				$table[$row][$column] = $before[$row] === $after[$column] ? $table[$row + 1][$column + 1] + 1 : max($table[$row + 1][$column],$table[$row][$column + 1]);
			endfor;
		endfor;
		$removed = array();
		$added = array();
		$row = 0;
		$column = 0;
		while($row < $rows and $column < $columns):
			if($before[$row] === $after[$column]):
				$row++;
				$column++;
			elseif($table[$row + 1][$column] >= $table[$row][$column + 1]):
				$removed[$row++] = true;
			else:
				$added[$column++] = true;
			endif;
		endwhile;
		while($row < $rows):
			$removed[$row++] = true;
		endwhile;
		while($column < $columns):
			$added[$column++] = true;
		endwhile;
		return array($removed,$added);
	}
	private function summary(string $description,string $fallback) : string {
		return $description === strval(null) ? $this->clip($fallback) : $this->clip($description);
	}
	private function summaryCounts(int $number) : string {
		$parts = array();
		foreach($this->history->counts($number) as $section => $counts):
			$chips = array();
			foreach(array('added'=>chr(43),'changed'=>chr(126),'removed'=>'−') as $change => $sign):
				if($counts[$change] > 0):
					$chips []= '<b class="delta delta-'.$change.'" dir="ltr">'.$sign.$counts[$change].'</b>';
				endif;
			endforeach;
			if(empty($chips) === false):
				$parts []= '<span class="layer-count">'.$this->t('nav.'.$section).implode($chips).'</span>';
			endif;
		endforeach;
		return '<span class="layer-counts">'.(empty($parts) ? $this->t('layers.same') : implode($parts)).'</span>';
	}
	private function usage(array $keys) : string {
		$blocks = array();
		foreach(array('returned'=>array('doc.returned','method'),'accepted'=>array('doc.accepted','method'),'contained'=>array('doc.contained','constructor')) as $relation => list($title,$kind)):
			$names = array();
			foreach($keys as $key):
				$names = array_merge($names,$this->catalog->$relation[$key] ?? array());
			endforeach;
			$names = array_values(array_unique($names));
			if(empty($names) === false):
				$blocks []= '<h3>'.$this->t($title).'<span class="count" dir="ltr">'.self::number(count($names)).'</span></h3>'.$this->references(array_map(fn(string $name) : array => array($kind,$name),$names));
			endif;
		endforeach;
		return implode($blocks);
	}
	private function timeline(Kind $kind,string $name) : string {
		$items = array();
		foreach(array_reverse($this->history->timeline($kind,$name)) as $entry):
			$items []= '<a class="ref" href="'.$this->url('layer/'.$entry['layer'].chr(47).chr(35).$kind->plural().chr(45).self::e($name)).'">Layer '.$entry['layer'].'<b class="delta delta-'.$entry['change'].'">'.$this->t('layers.'.$entry['change']).'</b></a>';
		endforeach;
		return empty($items) ? strval(null) : '<div class="refs">'.implode($items).'</div>';
	}
	private function pager(Kind $kind,string $group,string $name) : string {
		$names = $this->catalog->groups[$group][$kind->value];
		$index = array_search($name,$names,true);
		$pager = fn(? string $other) : ? array => is_null($other) ? null : array($this->catalog->path($kind,$other),self::e($other));
		return $this->pagers($pager($names[$index - 1] ?? null),$pager($names[$index + 1] ?? null));
	}
	private function pagers(? array $previous,? array $next) : string {
		$pagers = array();
		foreach(array('previous'=>$previous,'next'=>$next) as $side => $target):
			if(is_null($target)):
				$pagers []= '<span></span>';
				continue;
			endif;
			$pagers []= implode(array(
				'<a class="pager pager-'.$side.'" href="'.$this->url($target[false]).'" rel="'.substr($side,0,4).'">',
				'<span class="pager-kind">'.($side === 'previous' ? $this->icon('arrow-left','flip') : strval(null)).$this->t('doc.'.$side).($side === 'next' ? $this->icon('arrow-right','flip') : strval(null)).'</span>',
				'<span class="pager-title" dir="ltr">'.$target[true].'</span>',
				'</a>'
			));
		endforeach;
		return '<footer class="doc-foot"><nav class="pagers">'.implode($pagers).'</nav></footer>';
	}
	private function head(array $parts) : string {
		return '<header class="doc-head">'.implode($parts).'</header>';
	}
	private function lead(string $description,string $self) : string {
		return $description === strval(null) ? '<p class="lead muted">'.$this->t('doc.nodescription').'</p>' : '<p class="lead" dir="ltr">'.$this->describe($description,$self).'</p>';
	}
	private function ltr(string $text) : string {
		return '<span dir="ltr">'.self::e($text).'</span>';
	}
	private function official() : string {
		return self::e(strval(parse_url($this->settings['telegram'],PHP_URL_HOST)));
	}
	private function fact(string $key,string $value,? string $link = null,? string $copy = null) : string {
		$body = '<span class="fact-label">'.$this->t($key).'</span><code dir="ltr">'.$value.'</code>';
		return match(true){
			is_null($copy) === false => '<button class="fact" type="button" data-copy-text="'.$copy.'">'.$body.$this->icon('copy').$this->icon('check').'</button>',
			is_null($link) === false => '<a class="fact" href="'.$link.'" target="_blank" rel="noopener">'.$body.$this->icon('external-link').'</a>',
			default => '<span class="fact">'.$body.'</span>'
		};
	}
	private function group(Kind $kind,string $group,array $names,string $title,string $id) : string {
		$families = array();
		foreach($names as $name):
			$type = $kind === Kind::TYPE ? $name : ($kind === Kind::CONSTRUCTOR ? strval($this->catalog->constructors[$name]->type) : strval(null));
			$families[$this->catalog->group(Kind::TYPE,$type) === $group ? $this->catalog->family($type) : strval(null)] []= $name;
		endforeach;
		if(count($families) > 1):
			uksort($families,fn(string $first,string $second) : int => (intval(in_array($first,array(strval(null),Catalog::OTHER),true)) <=> intval(in_array($second,array(strval(null),Catalog::OTHER),true))) ?: Catalog::compare($first,$second));
			$body = strval(null);
			foreach($families as $family => $members):
				$family = strval($family);
				$label = in_array($family,array(strval(null),Catalog::OTHER),true) ? $this->t('list.other') : $this->ltr($family);
				$body .= '<div class="list-family" data-filter-group><h3 id="'.self::e($id.chr(45).($family === strval(null) ? Catalog::OTHER : $family)).'">'.$label.'<span class="count" dir="ltr">'.count($members).'</span></h3><ul class="def-list">'.implode(array_map(fn(string $name) : string => $this->row($kind,$name),$members)).'</ul></div>';
			endforeach;
		else:
			$body = '<ul class="def-list">'.implode(array_map(fn(string $name) : string => $this->row($kind,$name),$names)).'</ul>';
		endif;
		return '<section class="list-group" id="'.self::e($id).'" data-filter-group><h2>'.$title.'<span class="count" dir="ltr">'.self::number(count($names)).'</span></h2>'.$body.'</section>';
	}
	private function filter(array $names = array()) : string {
		$choices = strval(null);
		if(array_any($names,fn(string $name) : bool => is_null($this->descriptions->access($name)) === false)):
			$choices = '<div class="filter-access" role="group"'.$this->label('access.title').chr(62);
			foreach(array('all'=>array(),'users'=>array('user'),'bots'=>array('bot')) as $choice => $icons):
				$choices .= '<button type="button" data-filter-access="'.$choice.'" aria-pressed="'.($choice === 'all' ? 'true' : 'false').'">'.implode(array_map($this->icon(...),$icons)).$this->t('access.filter.'.$choice).'</button>';
			endforeach;
			$choices .= '</div>';
		endif;
		return '<div class="filter"><label class="filter-field">'.$this->icon('list-filter').'<input type="search" data-filter autocomplete="off" autocapitalize="off" spellcheck="false" dir="ltr"'.$this->label('list.filter','placeholder').$this->label('list.filter').'></label>'.$choices.'<span class="filter-count" data-filter-count dir="ltr"></span></div>';
	}
	private function empty() : string {
		return '<p class="notice" data-filter-empty hidden>'.$this->icon('info').$this->t('list.empty').'</p>';
	}
}

?>