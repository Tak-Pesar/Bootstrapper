<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\Opcode;

final class Emitter {
	private array $strings = array();

	static public function emit(Program $program,string $fingerprint,int $flags = 0) : string {
		return new self()->assemble($program,$fingerprint,$flags);
	}
	public function assemble(Program $program,string $fingerprint,int $flags = 0) : string {
		$this->collect($program);
		$records = strval(null);
		$ids = array();
		$methods = array();
		$constructors = array();
		foreach($program->combinators as $combinator):
			$offset = strlen($records);
			$records .= $this->record($combinator);
			$ids[$combinator->id] ??= $offset;
			if($combinator->function):
				$methods[strtolower($combinator->name)] = $offset;
			else:
				$constructors[strtolower($combinator->name)] = $offset;
			endif;
		endforeach;
		ksort($ids,SORT_NUMERIC);
		$sections = array();
		$sections []= implode(array_map(fn(array $source) : string => pack('vvV',$this->strings[$source[false]],0,$source[true]),$program->sources));
		$sections []= implode(array_map(fn(int $id,int $offset) : string => pack('VV',$id,$offset),array_keys($ids),$ids));
		$sections []= $this->names($methods);
		$sections []= $this->names($constructors);
		$position = 0;
		$table = strval(null);
		foreach(array_keys($this->strings) as $string):
			$table .= pack('V',$position);
			$position += strlen(strval($string));
		endforeach;
		$sections []= $table.pack('V',$position);
		$sections []= implode(array_keys($this->strings));
		$sections []= $records;
		$offsets = array();
		$position = Schema::HEADER;
		foreach($sections as $section):
			$offsets []= $position;
			$position += strlen($section);
		endforeach;
		$body = implode($sections);
		$counts = pack('V5',count($program->sources),count($ids),count($methods),count($constructors),count($this->strings));
		return Schema::MAGIC.pack('vvVV',Schema::VERSION,$flags,crc32($body),$position).$fingerprint.$counts.pack('V7',...$offsets).$body;
	}
	private function collect(Program $program) : void {
		$strings = array();
		foreach($program->sources as $source):
			$strings[$source[false]] = true;
		endforeach;
		foreach($program->combinators as $combinator):
			$strings[$combinator->name] = true;
			$strings[$combinator->predicate] = true;
			$strings[$combinator->type] = true;
			foreach($combinator->fields as $field):
				$strings[$field->name] = true;
				$strings[$field->text] = true;
			endforeach;
		endforeach;
		ksort($strings,SORT_STRING);
		count($strings) <= 0xffff || throw new \OverflowException('The schema has too many distinct names to be compiled');
		$this->strings = array_flip(array_keys($strings));
	}
	private function record(Combinator $combinator) : string {
		$result = is_null($combinator->result) ? strval(null) : $this->code($combinator->result);
		$record = pack('VCCvvvvC',$combinator->id,intval($combinator->function),count($combinator->fields),$combinator->layer,$this->strings[$combinator->name],$this->strings[$combinator->predicate],$this->strings[$combinator->type],strlen($result)).$result;
		foreach($combinator->fields as $field):
			$record .= pack('vvCC',$this->strings[$field->name],$this->strings[$field->text],$field->slot ?? 0xff,intval($field->bit)).$this->code($field->code);
		endforeach;
		return $record;
	}
	private function code(array $code) : string {
		list($opcode,$argument) = $code;
		return match($opcode){
			Opcode::FLAGS => pack('CC',$opcode,$argument),
			Opcode::VECTOR , Opcode::BAREVECTOR => chr($opcode).$this->code($argument),
			Opcode::BARE => pack('CV',$opcode,$argument),
			default => chr($opcode)
		};
	}
	private function names(array $names) : string {
		$entries = array();
		foreach($names as $name => $offset):
			$entries []= array(crc32(strval($name)),strval($name),$offset);
		endforeach;
		usort($entries,fn(array $a,array $b) : int => array($a[0],$a[1]) <=> array($b[0],$b[1]));
		return implode(array_map(fn(array $entry) : string => pack('VV',$entry[0],$entry[2]),$entries));
	}
}

?>