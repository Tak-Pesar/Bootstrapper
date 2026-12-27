<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

final class Output {
	public const string MANIFEST = 'manifest.json';

	public int $written = 0;
	public int $unchanged = 0;
	public int $removed = 0;

	private array $files = array();
	private array $folders = array();

	public function __construct(public readonly string $root,public readonly bool $dry = false){
	}
	public function put(string $path,string $content) : void {
		if(array_key_exists($path,$this->files)):
			throw new \LogicException('The file '.$path.' is generated twice');
		elseif($path === self::MANIFEST or str_contains($path,chr(46).chr(46)) or str_starts_with($path,chr(47))):
			throw new \LogicException('The path '.$path.' can not be generated');
		endif;
		$this->files[$path] = hash('sha256',$content);
		$target = $this->root.DIRECTORY_SEPARATOR.str_replace(chr(47),DIRECTORY_SEPARATOR,$path);
		if(is_file($target) and filesize($target) === strlen($content) and hash_file('sha256',$target) === $this->files[$path]):
			$this->unchanged++;
			return;
		endif;
		$this->written++;
		if($this->dry === false):
			$this->folder(dirname($target));
			$this->write($target,$content);
		endif;
	}
	public function copy(string $path,string $source) : void {
		$content = @file_get_contents($source);
		$this->put($path,is_string($content) ? $content : throw new \RuntimeException('Could not read '.$source));
	}
	public function previous() : array {
		$content = @file_get_contents($this->root.DIRECTORY_SEPARATOR.self::MANIFEST);
		$data = is_string($content) ? json_decode($content,true) : null;
		return is_array($data['files'] ?? null) ? array_filter($data['files'],is_string(...)) : array();
	}
	public function finish() : array {
		$stale = array_diff($this->previous(),array_keys($this->files));
		$this->removed = count($stale);
		$paths = array_keys($this->files);
		sort($paths,SORT_STRING);
		$context = hash_init('sha256');
		foreach($paths as $path):
			hash_update($context,$path.chr(0).$this->files[$path].chr(10));
		endforeach;
		$digest = hash_final($context);
		$manifest = json_encode(array('digest'=>$digest,'files'=>$paths),JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
		$target = $this->root.DIRECTORY_SEPARATOR.self::MANIFEST;
		$same = (is_file($target) and file_get_contents($target) === $manifest);
		if($this->dry === false):
			foreach($stale as $path):
				if(str_contains($path,chr(46).chr(46)) === false and str_starts_with($path,chr(47)) === false):
					$file = $this->root.DIRECTORY_SEPARATOR.str_replace(chr(47),DIRECTORY_SEPARATOR,$path);
					is_file($file) and @unlink($file);
					$this->sweep(dirname($file));
				endif;
			endforeach;
			if($same === false):
				$this->folder($this->root);
				$this->write($target,$manifest);
			endif;
		endif;
		return array('files'=>count($paths),'written'=>$this->written,'unchanged'=>$this->unchanged,'removed'=>$this->removed,'digest'=>$digest,'clean'=>boolval($this->written === 0 and $this->removed === 0 and $same));
	}
	private function folder(string $folder) : void {
		if(array_key_exists($folder,$this->folders) === false):
			is_dir($folder) || @mkdir($folder,0777,true) || is_dir($folder) || throw new \RuntimeException('Could not create the folder '.$folder);
			$this->folders[$folder] = true;
		endif;
	}
	private function write(string $target,string $content) : void {
		$temporary = $target.chr(46).bin2hex(random_bytes(4)).'.tmp';
		try {
			@file_put_contents($temporary,$content) === strlen($content) || throw new \RuntimeException('Could not write '.$temporary);
			@rename($temporary,$target) || throw new \RuntimeException('Could not move '.$temporary.' to '.$target);
		} catch(\Throwable $error){
			is_file($temporary) and @unlink($temporary);
			throw $error;
		}
	}
	private function sweep(string $folder) : void {
		$root = rtrim($this->root,DIRECTORY_SEPARATOR);
		while(strlen($folder) > strlen($root) and str_starts_with($folder,$root.DIRECTORY_SEPARATOR) and is_dir($folder) and count(scandir($folder)) === 2):
			@rmdir($folder);
			unset($this->folders[$folder]);
			$folder = dirname($folder);
		endwhile;
	}
}

?>