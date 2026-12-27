<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

final class Site {
	public const array STYLES = array('tokens.css','base.css','layout.css','search.css','reference.css','interact.css');
	public const array SCRIPTS = array('core.js','engine.js','search.js','app.js');
	public const array LOCALES = array('en','fa');
	public const array IMAGES = array('logo-1-sprout-plane.svg'=>'logo.svg','logo-2-leaf-bubble.svg'=>'leaf.svg','badge.svg'=>'badge.svg','touch.png'=>'touch.png','favicon.ico'=>'favicon.ico');
	public const array FONTS = array(
		'inter-latin-wght-normal.woff2'=>array('Inter Variable','100 900','U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD'),
		'inter-latin-ext-wght-normal.woff2'=>array('Inter Variable','100 900','U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF'),
		'jetbrains-mono-latin-wght-normal.woff2'=>array('JetBrains Mono Variable','100 800','U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD'),
		'vazirmatn-arabic-wght-normal.woff2'=>array('Vazirmatn Variable','100 900','U+0600-06FF, U+0750-077F, U+0870-088E, U+0890-0891, U+0897-08E1, U+08E3-08FF, U+200C-200E, U+2010-2011, U+204F, U+2E41, U+FB50-FDFF, U+FE70-FE74, U+FE76-FEFC')
	);

	public function __construct(private readonly Catalog $catalog,private readonly Descriptions $descriptions,private readonly History $history,private readonly string $resources,private readonly string $base = '/'){
	}
	static public function flatten(array $texts,string $prefix = '') : array {
		$flat = array();
		foreach($texts as $key => $value):
			$flat += is_array($value) ? self::flatten($value,$prefix.$key.chr(46)) : array($prefix.$key=>strval($value));
		endforeach;
		return $flat;
	}
	public function locale(string $code) : array {
		$file = $this->resources.DIRECTORY_SEPARATOR.'locales'.DIRECTORY_SEPARATOR.$code.'.php';
		$texts = is_file($file) ? require $file : throw new \RuntimeException('The locale file '.$file.' was not found');
		return self::flatten(is_array($texts) ? $texts : throw new \RuntimeException('The locale file '.$file.' must return an array'));
	}
	public function build(Output $output) : array {
		$locales = array_combine(self::LOCALES,array_map($this->locale(...),self::LOCALES));
		$english = current($locales);
		foreach($locales as $code => $texts):
			$difference = array_merge(array_diff_key($english,$texts),array_diff_key($texts,$english));
			if(empty($difference) === false):
				throw new \RuntimeException('The locale '.$code.' does not have the same texts as '.array_key_first($locales).' : '.implode(' , ',array_keys($difference)));
			endif;
		endforeach;
		$pages = new Pages($this->catalog,$this->descriptions,$this->history,$english,$this->base);
		$addresses = array();
		$emit = function(array $page) use($output,$pages,& $addresses) : void {
			$file = $page['file'] ?? $page['path'].'index.html';
			$output->put($file,$pages->page($page,$page['html']));
			if(isset($page['error']) === false):
				$addresses []= $page['path'];
			endif;
		};
		$emit($pages->home());
		foreach(array(Kind::METHOD,Kind::TYPE,Kind::CONSTRUCTOR) as $kind):
			$emit($pages->listing($kind));
		endforeach;
		foreach(array_keys($this->catalog->groups) as $group):
			$emit($pages->spaces(strval($group)));
		endforeach;
		foreach(array(...array_values($this->catalog->methods),...array_values($this->catalog->constructors)) as $definition):
			$emit($pages->definition($definition));
		endforeach;
		foreach(array_keys($this->catalog->types) as $type):
			$emit($pages->type(strval($type)));
		endforeach;
		$emit($pages->core());
		$emit($pages->files());
		$emit($pages->layers());
		foreach(array_keys($this->history->layers) as $layer):
			$emit($pages->layer($layer));
		endforeach;
		$emit($pages->missing());
		$output->put('assets/shell.js',$pages->shell());
		$output->put('assets/site.css',$this->styles());
		$output->put('assets/site.js',$this->scripts($locales,$pages->tail()));
		foreach(array_keys(self::FONTS) as $font):
			$output->copy('assets/fonts/'.$font,$this->resources.DIRECTORY_SEPARATOR.'fonts'.DIRECTORY_SEPARATOR.$font);
		endforeach;
		foreach(self::IMAGES as $image => $name):
			$output->copy('assets/images/'.$name,$this->resources.DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.$image);
		endforeach;
		$output->put('assets/icons.svg',Icons::sprite());
		$output->put('search/index.json',Search::index($this->catalog,$this->descriptions,$this->history));
		foreach($this->catalog->sources as $source => $information):
			$output->put('schema/'.$source,$information['content']);
			$output->put('schema/'.basename(strval($source),'.tl').'.json',Search::schema($this->catalog,strval($source)));
		endforeach;
		sort($addresses,SORT_STRING);
		$output->put('sitemap.xml','<?xml version="1.0" encoding="UTF-8"?>'.chr(10).'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.chr(10).implode(array_map(fn(string $address) : string => '<url><loc>'.Layout::URL.chr(47).Layout::e($address).'</loc></url>'.chr(10),$addresses)).'</urlset>'.chr(10));
		$output->put('robots.txt','User-agent: *'.chr(10).'Allow: /'.chr(10).'Sitemap: '.Layout::URL.'/sitemap.xml'.chr(10));
		$output->put('.nojekyll',strval(null));
		return $output->finish() + array('pages'=>count($addresses) + 1);
	}
	private function read(string $folder,string $file) : string {
		$content = @file_get_contents($this->resources.DIRECTORY_SEPARATOR.$folder.DIRECTORY_SEPARATOR.$file);
		return is_string($content) ? rtrim(str_replace(chr(13),strval(null),$content)).chr(10) : throw new \RuntimeException('Could not read the '.$folder.' file '.$file);
	}
	private function styles() : string {
		$faces = strval(null);
		foreach(self::FONTS as $font => list($family,$weight,$range)):
			$faces .= '@font-face{font-family:\''.$family.'\';font-style:normal;font-display:swap;font-weight:'.$weight.';src:url(fonts/'.$font.') format(\'woff2-variations\');unicode-range:'.$range.'}'.chr(10);
		endforeach;
		return $faces.implode(chr(10),array_map(fn(string $file) : string => $this->read('theme',$file),self::STYLES));
	}
	private function scripts(array $locales,string $tail) : string {
		$data = json_encode(array('locales'=>$locales,'kinds'=>Search::KINDS,'tail'=>$tail),JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
		return '(function(){'.chr(10).'\'use strict\';'.chr(10).'const site = '.$data.';'.chr(10).implode(chr(10),array_map(fn(string $file) : string => $this->read('client',$file),self::SCRIPTS)).'})();'.chr(10);
	}
}

?>