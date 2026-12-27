<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

final class Icons {
	private array $symbols = array();

	public function __construct(string $folder){
		foreach(glob($folder.DIRECTORY_SEPARATOR.'*.svg') ?: array() as $file):
			$content = preg_replace('~<!--.*?-->~s',strval(null),strval(file_get_contents($file)));
			if(preg_match('~<svg\b([^>]*)>(.*)</svg>~s',$content,$match)):
				$box = preg_match('~viewBox="([^"]+)"~',$match[1],$view) ? $view[1] : '0 0 24 24';
				$this->symbols[basename($file,'.svg')] = '<symbol id="'.basename($file,'.svg').'" viewBox="'.$box.'">'.trim(preg_replace('~\s+~',chr(32),$match[2])).'</symbol>';
			endif;
		endforeach;
		ksort($this->symbols,SORT_STRING);
	}
	public function has(string $name) : bool {
		return array_key_exists($name,$this->symbols);
	}
	public function names() : array {
		return array_keys($this->symbols);
	}
	public function sprite() : string {
		return '<svg xmlns="http://www.w3.org/2000/svg">'.implode($this->symbols).'</svg>'.chr(10);
	}
}

?>