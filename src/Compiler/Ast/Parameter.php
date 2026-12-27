<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler\Ast;

final readonly class Parameter {
	public function __construct(public ? string $name,public ? Type $type,public ? string $flag,public ? int $bit,public string $text,public int $line,public int $column,public bool $native = false,public ? string $multiplier = null,public ? array $group = null){
	}
	public function format(bool $named = true) : string {
		$text = ($named and is_null($this->name) === false) ? $this->name.chr(58) : strval(null);
		if(is_null($this->group) === false):
			return $text.(is_null($this->multiplier) ? strval(null) : $this->multiplier.chr(42)).chr(91).chr(32).implode(array_map(fn(Parameter $parameter) : string => $parameter->format().chr(32),$this->group)).chr(93);
		elseif(is_null($this->type)):
			return $text.chr(63);
		else:
			return $text.(is_null($this->flag) ? strval(null) : $this->flag.chr(46).$this->bit.chr(63)).$this->type->format();
		endif;
	}
	public function isPlain() : bool {
		return is_null($this->name) === false and is_null($this->type) === false and is_null($this->group);
	}
}

?>