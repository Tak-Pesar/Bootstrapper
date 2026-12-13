<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tl;

use Tak\Liveproto\Utils\Instance;

final class Descriptor {
	public readonly string $header;
	public readonly array $names;
	public readonly array $defaults;
	public readonly array $order;
	public readonly array $flags;

	public function __construct(public readonly int $id,public readonly string $name,public readonly string $predicate,public readonly string $type,public readonly bool $function,public readonly int $layer,public readonly array $fields,public readonly array $params,public readonly ? array $result){
		$names = array();
		$defaults = array();
		$required = array();
		$optional = array();
		$flags = array();
		foreach($fields as list($opcode,$name,$slot,$mask,$argument)):
			if($opcode === Opcode::FLAGS):
				$flags[$argument] ??= array();
			else:
				$names[$name] = true;
				$defaults[$name] = $opcode === Opcode::TRUE ? false : null;
				if($mask === 0):
					$required []= $name;
				else:
					$optional []= $name;
					$flags[$slot] []= array($name,$mask,$opcode === Opcode::TRUE);
				endif;
			endif;
		endforeach;
		$this->header = pack('V',$id);
		$this->names = $names;
		$this->defaults = $defaults;
		$this->order = array_merge($required,$optional);
		$this->flags = $flags;
	}
	public function create(array $dictionary = array()) : Instance {
		return Schema::classes() ? new ($this->class())($dictionary) : new TLObject($dictionary,$this);
	}
	static public function __set_state(array $properties) : object {
		return $properties['function'] ? Schema::method($properties['name']) : Schema::constructor($properties['name']);
	}
	public function class() : string {
		$split = explode(chr(46),$this->name,2);
		return 'Tak\\Liveproto\\Tl\\'.($this->function ? 'Functions' : 'Types').'\\'.(count($split) > 1 ? ucfirst($split[false]) : 'Other').'\\'.ucfirst(end($split));
	}
}

?>