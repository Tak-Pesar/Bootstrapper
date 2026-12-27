<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler\Ast;

final readonly class Type {
	public function __construct(public string $name,public bool $bare,public bool $bang,public array $arguments,public string $text,public int $line,public int $column){
	}
	public function isBare() : bool {
		$position = strrpos($this->name,chr(46));
		return $this->bare or ctype_lower($this->name[$position === false ? 0 : $position + 1]);
	}
	public function isNat() : bool {
		return $this->name === chr(35);
	}
	public function format() : string {
		$text = ($this->bang ? chr(33) : strval(null)).($this->bare ? chr(37) : strval(null)).$this->name;
		return empty($this->arguments) ? $text : $text.chr(60).implode(chr(44),array_map(fn(Type $argument) : string => $argument->format(),$this->arguments)).chr(62);
	}
	public function space() : ? string {
		$position = strrpos($this->name,chr(46));
		return $position === false ? null : substr($this->name,0,$position);
	}
}

?>