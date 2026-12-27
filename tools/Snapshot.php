<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tools;

use Tak\Liveproto\Compiler\Compiler;

final readonly class Snapshot {
	public int $layer;
	public int $revision;
	public string $repository;

	public function __construct(public string $folder,public string $path,public array $metadata){
		$this->layer = intval($metadata['layer']);
		$this->revision = intval($metadata['revision']);
		$this->repository = strval($metadata['repository']);
	}
	public function names() : array {
		return array_column($this->metadata['files'],'name');
	}
	public function contents() : array {
		$contents = array();
		foreach($this->names() as $name):
			$content = @file_get_contents($this->folder.DIRECTORY_SEPARATOR.$name);
			$contents[$name] = is_string($content) ? $content : throw new \RuntimeException('Could not read '.$this->path.chr(47).$name);
		endforeach;
		return $contents;
	}
	public function main() : string {
		return current($this->contents());
	}
	public function format() : string {
		return strval($this->metadata['format'] ?? 'tl');
	}
	public function sources() : array {
		return $this->format() === 'json' ? array_map(Json::convert(...),$this->contents()) : $this->contents();
	}
	public function documents() : array {
		return Compiler::parse($this->sources());
	}
	public function label() : string {
		return 'Layer '.$this->layer.($this->revision > 1 ? ' ( revision '.$this->revision.' )' : strval(null));
	}
}

?>