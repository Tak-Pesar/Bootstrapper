<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

use Tak\Liveproto\Compiler\Ast\Declaration;

use Tak\Liveproto\Compiler\Ast\Parameter;

final class Definition {
	public readonly array $arguments;
	public string $slug;
	public ? string $type = null;
	public array $links = array();
	public array $versions = array();

	public function __construct(public readonly Kind $kind,public readonly string $name,public readonly int $id,public readonly string $source,public readonly string $group,public readonly int $layer,public readonly Declaration $declaration){
		$this->arguments = array_map(fn(Parameter $parameter) : Argument => new Argument($parameter),$declaration->parameters);
		$this->slug = $name;
	}
	public function hex() : string {
		return sprintf('%08x',$this->id);
	}
	public function signed() : int {
		return $this->id > 0x7fffffff ? $this->id - 0x100000000 : $this->id;
	}
	public function short() : string {
		$position = strpos($this->name,chr(46));
		return $position === false ? $this->name : substr($this->name,$position + 1);
	}
	public function text() : string {
		return $this->declaration->text;
	}
	public function result() : string {
		return $this->declaration->result->text;
	}
	public function schema() : string {
		return basename($this->source,'.tl');
	}
	public function all() : array {
		return array($this,...$this->versions);
	}
}

?>