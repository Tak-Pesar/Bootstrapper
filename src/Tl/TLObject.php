<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tl;

use Tak\Liveproto\Utils\Binary;

use Tak\Liveproto\Utils\Instance;

final class TLObject extends Instance {
	public function __construct(array $dictionary = array(),protected ? Descriptor $tl = null){
		$this->sdtClass = $dictionary;
	}
	static public function revive(mixed $value) : mixed {
		if(is_array($value)):
			foreach($value as $key => $item):
				if(is_array($item) or is_object($item)):
					$value[$key] = self::revive($item);
				endif;
			endforeach;
		elseif($value instanceof \__PHP_Incomplete_Class):
			$properties = (array) $value;
			$split = explode(chr(92),strval($properties['__PHP_Incomplete_Class_Name']));
			if(count($split) === 6 and str_starts_with(implode(chr(92),$split),__NAMESPACE__.chr(92))):
				$name = lcfirst($split[5]);
				$name = $split[4] === 'Other' ? $name : lcfirst($split[4]).chr(46).$name;
				$tl = $split[3] === 'Functions' ? Schema::method($name) : Schema::constructor($name);
				return new self(self::revive($properties[chr(0).chr(42).chr(0).'sdtClass'] ?? array()),$tl);
			endif;
		elseif($value instanceof \stdClass):
			foreach(get_object_vars($value) as $key => $item):
				if(is_array($item) or is_object($item)):
					$value->$key = self::revive($item);
				endif;
			endforeach;
		endif;
		return $value;
	}
	public function with(array $dictionary) : static {
		return new self($dictionary,$this->tl);
	}
	public function request(mixed ...$arguments) : Binary {
		$writer = new Binary(true);
		return $writer->write(Encoder::encode($this->getDescriptor(),$arguments));
	}
	public function response(Binary $reader) : object {
		$tl = $this->getDescriptor();
		return $tl->function ? new self(array('result'=>$reader->readObject()),$tl) : $reader->readFields($tl);
	}
	public function stream(bool $resolveKeys = false) : Binary {
		$tl = $this->getDescriptor();
		$writer = new Binary(true);
		return $writer->write(Encoder::encode($tl,$resolveKeys ? array_intersect_key($this->sdtClass,$tl->names) : $this->sdtClass));
	}
	public function read() : string {
		return Encoder::encode($this->tl ?? $this->getDescriptor(),$this->sdtClass);
	}
	public function getDescriptor() : Descriptor {
		return $this->tl ?? throw new \LogicException('The object is not bound to any constructor !');
	}
	public function getClass() : string {
		return is_null($this->tl) ? strval(null) : $this->tl->name;
	}
	public function getType() : string {
		return $this->getDescriptor()->type;
	}
	public function clone(string | object $object,bool $deep = false) : object {
		$cloned = $object instanceof self ? $object->with($this->sdtClass) : new $object($this->sdtClass);
		if($cloned instanceof Instance):
			$cloned = $cloned->setClient($this->getClient());
			if($deep):
				$cloned = $cloned->stream(true)->readObject();
			endif;
		endif;
		return $cloned;
	}
	public function __serialize() : array {
		return array('tl'=>$this->tl?->name,'function'=>$this->tl?->function,'sdtClass'=>$this->sdtClass);
	}
	public function __unserialize(array $data) : void {
		$this->sdtClass = self::revive($data['sdtClass'] ?? array());
		$this->tl = is_null($data['tl'] ?? null) ? null : ($data['function'] ? Schema::method($data['tl']) : Schema::constructor($data['tl']));
	}
	static public function __set_state(array $arrays) : object {
		return new self($arrays['sdtClass'],$arrays['tl'] ?? null);
	}
}

?>