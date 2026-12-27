<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

abstract class Layout {
	public const array TABS = array('methods'=>'methods/','types'=>'types/','constructors'=>'constructors/','layers'=>'layers/');

	public function __construct(protected readonly Catalog $catalog,protected readonly Descriptions $descriptions,protected readonly History $history,protected readonly array $texts,protected readonly array $settings,protected readonly string $base = '/'){
	}
	static public function e(string $text) : string {
		return htmlspecialchars($text,ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5,'UTF-8');
	}
	static public function number(int $number) : string {
		return number_format($number,0,chr(46),chr(44));
	}
	public function url(string $path = '') : string {
		return $this->base.$path;
	}
	public function text(string $key,? int $number = null) : string {
		$text = $this->texts[$key] ?? throw new \LogicException('The text '.$key.' is not defined');
		return is_null($number) ? $text : str_replace('{n}',self::number($number),$text);
	}
	public function t(string $key,? int $number = null) : string {
		return '<span data-t="'.$key.chr(34).(is_null($number) ? strval(null) : ' data-n="'.$number.chr(34)).chr(62).self::e($this->text($key,$number)).'</span>';
	}
	public function label(string $key,string $attribute = 'aria-label') : string {
		return chr(32).$attribute.'="'.self::e($this->text($key)).'" data-t-'.str_replace('aria-',strval(null),$attribute).'="'.$key.chr(34);
	}
	public function icon(string $name,string $class = '') : string {
		$this->settings['icons']->has($name) || throw new \LogicException('The icon '.$name.' is not defined');
		return '<svg class="'.trim('icon icon-'.$name.chr(32).$class).'" aria-hidden="true"><use href="'.$this->base.'assets/icons.svg#'.$name.'"/></svg>';
	}
	public function space(string $group) : string {
		return 'namespace/'.$group.chr(47);
	}
	public function target(array $target) : string {
		return match($target[false]){
			'core' => $this->url('core/#'.$target[true]),
			'layer' => $this->url('layer/'.$target[true].chr(47)),
			'namespace' => $this->url($this->space($target[true])),
			default => $this->url($this->catalog->path(Kind::from($target[false]),$target[true]))
		};
	}
	public function page(array $page,string $main) : string {
		$title = $page['path'] === strval(null) ? $this->settings['name'].' , '.$this->text('site.title') : $page['title'].' | '.$this->settings['name'];
		$description = $page['description'] ?? $this->text('site.description');
		$address = $this->settings['url'].chr(47).($page['file'] ?? $page['path']);
		$error = boolval($page['error'] ?? false);
		$head = array(
			'<!doctype html>',
			'<html lang="en" dir="ltr" data-theme="dark">',
			'<head>',
			'<meta charset="utf-8">',
			'<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">',
			'<meta name="generator" content="LiveProto DocBuilder">',
			'<title>'.self::e($title).'</title>',
			'<meta name="description" content="'.self::e($description).'">',
			'<meta name="color-scheme" content="dark light">',
			'<meta name="theme-color" content="#06100d">',
			$error ? '<meta name="robots" content="noindex">' : '<link rel="canonical" href="'.self::e($address).'">',
			'<meta property="og:type" content="website">',
			'<meta property="og:site_name" content="'.$this->settings['name'].'">',
			'<meta property="og:title" content="'.self::e($title).'">',
			'<meta property="og:description" content="'.self::e($description).'">',
			$error ? strval(null) : '<meta property="og:url" content="'.self::e($address).'">',
			'<meta property="og:image" content="'.$this->settings['url'].'/assets/images/touch.png">',
			'<meta name="twitter:card" content="summary">',
			'<link rel="icon" href="'.$this->url('assets/images/badge.svg').'" type="image/svg+xml">',
			'<link rel="alternate icon" href="'.$this->url('assets/images/favicon.ico').'">',
			'<link rel="apple-touch-icon" href="'.$this->url('assets/images/touch.png').'">',
			...array_map(fn(string $font) : string => '<link rel="preload" href="'.$this->url('assets/fonts/'.$font).'" as="font" type="font/woff2" crossorigin>',$this->settings['preload']),
			'<link rel="stylesheet" href="'.$this->url('assets/site.css').'">',
			'<script defer src="'.$this->url('assets/site.js').'"></script>',
			'</head>'
		);
		$attributes = ' data-base="'.self::e($this->base).'" data-nav="'.self::e(strval($page['nav'] ?? null)).'" data-tab="'.self::e(strval($page['tab'] ?? null)).chr(34);
		return implode(chr(10),array_filter(array(
			...$head,
			'<body'.$attributes.chr(62),
			'<script src="'.$this->url('assets/shell.js').'"></script>',
			$main,
			'<noscript><nav class="fallback">'.implode(array_map(fn(string $tab,string $path) : string => '<a href="'.$this->url($path).'">'.self::e($this->text('nav.'.$tab)).'</a>',array('home',...array_keys(self::TABS)),array(strval(null),...array_values(self::TABS)))).'</nav></noscript>',
			'</body>',
			'</html>'
		),fn(string $line) : bool => $line !== strval(null))).chr(10);
	}
	public function shell(string $script) : string {
		$html = implode(chr(10),array('<a class="skip" href="#content">'.$this->t('nav.skip').'</a>',$this->header(),$this->sidebar()));
		$arguments = array(array_map(fn(array $language) : string => $language['direction'],$this->settings['locales']),array_map(fn(Kind $kind) : string => $kind->value,Kind::cases()),$this->base,$html);
		return '(function(){'.chr(10).$script.'shell('.implode(chr(44),array_map(fn(mixed $argument) : string => json_encode($argument,JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),$arguments)).');'.chr(10).'})();'.chr(10);
	}
	public function tail() : string {
		return $this->footer().'<button class="to-top" type="button" data-top'.$this->label('nav.top').' hidden>'.$this->icon('arrow-up').'</button>';
	}
	public function main(array $page,string $body,array $contents = array()) : string {
		$list = count($contents) < 2 ? strval(null) : '<ul>'.implode(array_map(fn(array $entry) : string => '<li'.(($entry[2] ?? 1) > 1 ? ' class="toc-level-2"' : strval(null)).'><a href="#'.self::e($entry[false]).'">'.$entry[true].'</a></li>',$contents)).'</ul>';
		return implode(chr(10),array_filter(array(
			'<main class="content'.(isset($page['class']) ? chr(32).$page['class'] : strval(null)).'" id="content">',
			'<div class="doc">',
			$this->breadcrumbs($page['crumbs'] ?? array()),
			$body,
			'</div>',
			$list === strval(null) ? strval(null) : '<aside class="toc"'.$this->label('doc.toc').'><div class="toc-inner" data-scroll="toc"><p class="toc-title">'.$this->icon('list-tree').$this->t('doc.toc').'</p><nav class="toc-list">'.$list.'</nav></div></aside>',
			'</main>'
		),fn(string $line) : bool => $line !== strval(null)));
	}
	protected function logo(int $size = 30) : string {
		return '<img class="brand-mark" src="'.$this->url('assets/images/logo.svg').'" width="'.$size.'" height="'.$size.'" alt=""><span class="brand-name" dir="ltr">Live<b>Proto</b></span><span class="brand-tag" dir="ltr">TL</span>';
	}
	protected function breadcrumbs(array $crumbs) : string {
		if(empty($crumbs)):
			return strval(null);
		endif;
		$items = array();
		foreach(array_values($crumbs) as $index => $crumb):
			list($label,$path) = $crumb;
			$items []= '<li>'.($index > 0 ? $this->icon('chevron-right','flip') : strval(null)).(is_null($path) ? '<span aria-current="page">'.$label.'</span>' : '<a href="'.$this->url($path).'">'.$label.'</a>').'</li>';
		endforeach;
		return '<nav class="breadcrumbs"'.$this->label('nav.breadcrumbs').'><ol>'.implode($items).'</ol></nav>';
	}
	protected function tabs() : string {
		$items = array();
		foreach(self::TABS as $tab => $path):
			$items []= '<li><a href="'.$this->url($path).'" data-tab="'.$tab.'">'.$this->t('nav.'.$tab).'</a></li>';
		endforeach;
		return '<nav class="tabs"'.$this->label('nav.main').'><ul>'.implode($items).'</ul></nav>';
	}
	protected function header() : string {
		$menu = array();
		foreach($this->settings['locales'] as $code => $language):
			$menu []= '<li><button type="button" data-lang="'.$code.'" lang="'.$code.'"><span class="lang-code" dir="ltr">'.self::e($language['label']).'</span><span dir="'.$language['direction'].'">'.self::e($language['name']).'</span>'.$this->icon('check').'</button></li>';
		endforeach;
		return implode(chr(10),array(
			'<header class="topbar">',
			'<div class="topbar-inner">',
			'<button class="icon-button menu-button" type="button" data-drawer aria-controls="sidebar" aria-expanded="false"'.$this->label('nav.menu').chr(62).$this->icon('menu').'</button>',
			'<a class="brand" href="'.$this->url().chr(34).$this->label('nav.home').chr(62).$this->logo().'</a>',
			$this->tabs(),
			'<button class="search-trigger" type="button" data-search aria-haspopup="dialog"'.$this->label('search.label').chr(62).$this->icon('search').'<span class="search-trigger-text">'.$this->t('search.placeholder').'</span><kbd dir="ltr"><span data-modifier>Ctrl</span> K</kbd></button>',
			'<div class="topbar-actions">',
			'<button class="icon-button search-button" type="button" data-search aria-haspopup="dialog"'.$this->label('search.label').chr(62).$this->icon('search').'</button>',
			'<div class="lang">',
			'<button class="lang-button" type="button" data-menu="lang-menu" aria-haspopup="true" aria-expanded="false" aria-controls="lang-menu"'.$this->label('nav.language').chr(62).$this->icon('globe').'<span dir="ltr" data-lang-short>'.self::e(current($this->settings['locales'])['label']).'</span>'.$this->icon('chevron-down','chevron').'</button>',
			'<ul class="lang-menu" id="lang-menu" hidden>'.implode($menu).'</ul>',
			'</div>',
			'<button class="icon-button theme-button" type="button" data-theme-toggle'.$this->label('nav.theme').chr(62).$this->icon('moon').$this->icon('sun').'</button>',
			'<a class="icon-button github-button" href="'.$this->settings['repository'].'" target="_blank" rel="noopener"'.$this->label('nav.github').chr(62).$this->icon('brand-github').'</a>',
			'</div>',
			'</div>',
			'</header>'
		));
	}
	protected function item(string $key,string $path,? string $icon,string $label,? int $count = null) : string {
		return '<li><a class="item" href="'.$this->url($path).'" data-nav="'.self::e($key).'">'.(is_null($icon) ? strval(null) : $this->icon($icon,'item-icon')).'<span class="item-label">'.$label.'</span>'.(is_null($count) ? strval(null) : '<span class="item-count">'.self::number($count).'</span>').'</a></li>';
	}
	protected function sidebar() : string {
		$browse = array(
			$this->item('home',strval(null),'house',$this->t('nav.home')),
			$this->item('methods','methods/','braces',$this->t('nav.methods'),count($this->catalog->methods)),
			$this->item('types','types/','shapes',$this->t('nav.types'),count($this->catalog->types)),
			$this->item('constructors','constructors/','box',$this->t('nav.constructors'),count($this->catalog->constructors)),
			$this->item('core','core/','binary',$this->t('nav.core')),
			$this->item('layers','layers/','history',$this->t('nav.layers')),
			$this->item('compare','compare/','git-compare-arrows',$this->t('compare.title')),
			$this->item('schema','schema/','file-code-2',$this->t('nav.schema'))
		);
		$spaces = array();
		foreach($this->catalog->groups as $group => $kinds):
			$spaces []= $this->item('space:'.$group,$this->space(strval($group)),null,self::e(strval($group)),array_sum(array_map(count(...),$kinds)));
		endforeach;
		$group = fn(string $key,array $items) : string => '<li class="group"><button class="group-toggle" type="button" aria-expanded="true" aria-controls="group-'.$key.'" data-group="'.$key.'"><span class="group-label">'.$this->t('nav.'.$key).'</span>'.$this->icon('chevron-down','chevron').'</button><div class="group-body" id="group-'.$key.'"><ul>'.implode($items).'</ul></div></li>';
		return implode(chr(10),array(
			'<aside class="sidebar" id="sidebar"'.$this->label('nav.sidebar').chr(62),
			'<div class="sidebar-head">',
			'<a class="brand" href="'.$this->url().'">'.$this->logo(26).'</a>',
			'<button class="icon-button" type="button" data-drawer-close'.$this->label('nav.close').chr(62).$this->icon('x').'</button>',
			'</div>',
			'<div class="sidebar-scroll" data-scroll="sidebar">',
			'<div class="sidebar-top">',
			'<a class="pill pill-version" href="'.$this->url('layers/').'" dir="ltr">Layer '.$this->catalog->layer().'</a>',
			'<a class="sidebar-link" href="'.$this->settings['documents'].'" target="_blank" rel="noopener">'.$this->t('nav.docs').$this->icon('external-link').'</a>',
			'</div>',
			'<nav class="tree"><ul>'.$group('browse',$browse).str_replace('class="group"','class="group group-spaces"',$group('spaces',$spaces)).'</ul></nav>',
			'</div>',
			'</aside>',
			'<div class="scrim" data-drawer-close hidden></div>'
		));
	}
	protected function footer() : string {
		return implode(chr(10),array(
			'<footer class="site-footer">',
			'<div class="footer-inner">',
			'<div class="footer-bar">',
			'<a class="footer-repo" href="'.$this->settings['repository'].'" target="_blank" rel="noopener" dir="ltr">'.$this->icon('brand-github').'<span>'.self::e(trim(strval(parse_url($this->settings['repository'],PHP_URL_PATH)),chr(47))).'</span></a>',
			'<p class="footer-slogan">'.$this->t('site.slogan').'</p>',
			'<p class="footer-made">'.$this->icon('heart').'<span>'.$this->t('footer.made').' <a href="'.$this->settings['author']['url'].'" target="_blank" rel="noopener" dir="ltr">'.self::e($this->settings['author']['name']).'</a></span></p>',
			'</div>',
			'</div>',
			'</footer>'
		));
	}
}

?>