<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

final class Site {
	private readonly array $settings;

	public function __construct(private readonly Catalog $catalog,private readonly Descriptions $descriptions,private readonly History $history,private readonly string $resources,private readonly string $base = '/'){
		$this->settings = self::settings($resources);
	}
	static public function settings(string $resources) : array {
		$file = $resources.DIRECTORY_SEPARATOR.'config.php';
		$settings = is_file($file) ? require $file : throw new \RuntimeException('The settings file '.$file.' was not found');
		is_array($settings) || throw new \RuntimeException('The settings file '.$file.' must return an array');
		$domain = @file_get_contents(dirname($resources).DIRECTORY_SEPARATOR.'CNAME');
		$settings['url'] = rtrim(is_string($domain) && trim($domain) !== strval(null) ? 'https://'.trim($domain) : strval($settings['url'] ?? 'http://localhost'),chr(47));
		$settings['icons'] = new Icons($resources.DIRECTORY_SEPARATOR.'icons');
		return $settings;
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
		$codes = array_map(strval(...),array_keys($this->settings['locales']));
		$locales = array_combine($codes,array_map($this->locale(...),$codes));
		$english = current($locales);
		foreach($locales as $code => $texts):
			$difference = array_merge(array_diff_key($english,$texts),array_diff_key($texts,$english));
			if(empty($difference) === false):
				throw new \RuntimeException('The locale '.$code.' does not have the same texts as '.array_key_first($locales).' : '.implode(' , ',array_keys($difference)));
			endif;
		endforeach;
		$pages = new Pages($this->catalog,$this->descriptions,$this->history,$english,$this->settings,$this->base);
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
		$emit($pages->compare());
		$emit($pages->missing());
		foreach(new Markdown($this->catalog,$this->descriptions,$this->history,$english,$this->settings)->files() as $path => $content):
			$output->put($path,$content);
		endforeach;
		$output->put('assets/shell.js',$pages->shell($this->read('client',$this->settings['shell'])));
		$output->put('assets/site.css',$this->styles());
		$output->put('assets/site.js',$this->scripts($locales,$pages->tail(),Search::starters($this->catalog,$this->descriptions)));
		foreach(array_keys($this->settings['fonts']) as $font):
			$output->copy('assets/fonts/'.$font,$this->resources.DIRECTORY_SEPARATOR.'fonts'.DIRECTORY_SEPARATOR.$font);
		endforeach;
		foreach($this->settings['images'] as $image => $name):
			$output->copy('assets/images/'.$name,$this->resources.DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.$image);
		endforeach;
		$output->put('assets/icons.svg',$this->settings['icons']->sprite());
		$output->put('layers/changes.json',Search::changes($this->history));
		$output->put('search/index.json',Search::index($this->catalog,$this->descriptions,$this->history));
		foreach($this->catalog->sources as $source => $information):
			$output->put('schema/'.$source,$information['content']);
			$output->put('schema/'.basename(strval($source),'.tl').'.json',Search::schema($this->catalog,strval($source)));
		endforeach;
		sort($addresses,SORT_STRING);
		$output->put('sitemap.xml','<?xml version="1.0" encoding="UTF-8"?>'.chr(10).'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.chr(10).implode(array_map(fn(string $address) : string => '<url><loc>'.$this->settings['url'].chr(47).Layout::e($address).'</loc></url>'.chr(10),$addresses)).'</urlset>'.chr(10));
		$output->put('robots.txt','User-agent: *'.chr(10).'Allow: /'.chr(10).'Sitemap: '.$this->settings['url'].'/sitemap.xml'.chr(10));
		$output->put('.nojekyll',strval(null));
		return $output->finish() + array('pages'=>count($addresses) + 1);
	}
	private function read(string $folder,string $file) : string {
		$content = @file_get_contents($this->resources.DIRECTORY_SEPARATOR.$folder.DIRECTORY_SEPARATOR.$file);
		return is_string($content) ? rtrim(str_replace(chr(13),strval(null),$content)).chr(10) : throw new \RuntimeException('Could not read the '.$folder.' file '.$file);
	}
	private function styles() : string {
		$faces = strval(null);
		foreach($this->settings['fonts'] as $font => list($family,$weight,$range)):
			$faces .= '@font-face{font-family:\''.$family.'\';font-style:normal;font-display:swap;font-weight:'.$weight.';src:url(fonts/'.$font.') format(\'woff2-variations\');unicode-range:'.$range.'}'.chr(10);
		endforeach;
		return $faces.implode(chr(10),array_map(fn(string $file) : string => $this->read('theme',$file),$this->settings['styles']));
	}
	private function scripts(array $locales,string $tail,array $starters) : string {
		$data = json_encode(array('locales'=>$locales,'languages'=>$this->settings['locales'],'kinds'=>Search::KINDS,'starters'=>$starters,'tail'=>$tail),JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
		return '(function(){'.chr(10).'\'use strict\';'.chr(10).'const site = '.$data.';'.chr(10).implode(chr(10),array_map(fn(string $file) : string => $this->read('client',$file),$this->settings['scripts'])).'})();'.chr(10);
	}
}

?>