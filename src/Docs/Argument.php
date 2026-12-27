<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

use Tak\Liveproto\Compiler\Ast\Parameter;

final readonly class Argument {
	public string $name;
	public string $text;
	public string $prefix;
	public string $type;
	public ? string $flag;
	public ? int $bit;

	public function __construct(Parameter $parameter){
		$this->name = strval($parameter->name);
		$this->text = $parameter->text;
		$this->type = $parameter->type->text;
		$this->prefix = substr($parameter->text,0,strlen($parameter->text) - strlen($parameter->type->text));
		$this->flag = $parameter->flag;
		$this->bit = $parameter->bit;
	}
	public function presence() : string {
		return match(true){
			$this->type === chr(35) => 'flags',
			is_null($this->flag) => 'required',
			$this->type === 'true' => 'switch',
			default => 'optional'
		};
	}
	public function mask() : ? string {
		return is_null($this->bit) ? null : '0x'.dechex(1 << $this->bit);
	}
}

?>