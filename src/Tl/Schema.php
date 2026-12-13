<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tl;

use Tak\Liveproto\Compiler\Compiler;

use Tak\Liveproto\Utils\Instance;

abstract class Schema {
	public const string MAGIC = 'LPTL';
	public const int VERSION = 1;
	public const int HEADER = 96;
	public const int CLASSES = 1;

	static private ? string $blob = null;
	static private array $header = array();
	static private bool $classes = false;
	static private array $ids = array();
	static private array $records = array();
	static private array $methods = array();
	static private array $constructors = array();
	static private array $strings = array();
	static private array $layers = array();

	static public function path() : string {
		return __DIR__.DIRECTORY_SEPARATOR.'schema.bin';
	}
	static public function header(string $blob,? int $size = null) : ? array {
		if(strlen($blob) < self::HEADER or str_starts_with($blob,self::MAGIC) === false):
			return null;
		endif;
		$header = unpack('vversion/vflags/Vchecksum/Vsize/a32fingerprint/Vsources/Vids/Vmethods/Vconstructors/Vstrings/V7offset',$blob,strlen(self::MAGIC));
		return ($header['version'] === self::VERSION and $header['size'] === ($size ?? strlen($blob))) ? $header : null;
	}
	static public function load(? string $path = null) : void {
		$blob = strval(@file_get_contents($path ?? self::path()));
		$header = self::header($blob);
		if(is_null($header) and is_null($path)):
			Compiler::build();
			$blob = strval(@file_get_contents(self::path()));
			$header = self::header($blob);
		endif;
		if(is_null($header) or crc32(substr($blob,self::HEADER)) !== $header['checksum']):
			throw new \RuntimeException('Please rerun TL Generator again because the compiled schema is missing or damaged !');
		endif;
		self::$blob = $blob;
		self::$header = $header;
		self::$classes = boolval($header['flags'] & self::CLASSES);
		self::$ids = array();
		self::$records = array();
		self::$methods = array();
		self::$constructors = array();
		self::$strings = array();
		self::$layers = array();
	}
	static public function classes() : bool {
		self::$blob ?? self::load();
		return self::$classes;
	}
	static public function fingerprint() : string {
		self::$blob ?? self::load();
		return bin2hex(self::$header['fingerprint']);
	}
	static public function layer(bool $secret = false) : int {
		return self::layers()[$secret ? 'secret.tl' : 'api.tl'] ?? throw new \Exception('The desired layer was not found !');
	}
	static public function id(int $id) : Descriptor {
		return self::$ids[$id] ?? self::find($id) ?? throw new \Exception('Constructor '.dechex($id & 0xffffffff).' not found ( layer : '.(self::layers()['api.tl'] ?? 0).' ) !');
	}
	static public function find(int $id) : ? Descriptor {
		$id &= 0xffffffff;
		if(array_key_exists($id,self::$ids) === false):
			self::$blob ?? self::load();
			$low = 0;
			$high = self::$header['ids'] - 1;
			while($low <= $high):
				$middle = ($low + $high) >> 1;
				$entry = unpack('Vid/Voffset',self::$blob,self::$header['offset2'] + ($middle << 3));
				if($entry['id'] === $id):
					return self::$ids[$id] = self::record($entry['offset']);
				elseif($entry['id'] < $id):
					$low = $middle + 1;
				else:
					$high = $middle - 1;
				endif;
			endwhile;
			return null;
		endif;
		return self::$ids[$id];
	}
	static public function method(string $name) : ? Descriptor {
		if(array_key_exists($name,self::$methods) === false):
			self::$blob ?? self::load();
			self::$methods[$name] = self::search($name,self::$header['methods'],self::$header['offset3']);
		endif;
		return self::$methods[$name];
	}
	static public function constructor(string $name) : ? Descriptor {
		if(array_key_exists($name,self::$constructors) === false):
			self::$blob ?? self::load();
			self::$constructors[$name] = self::search($name,self::$header['constructors'],self::$header['offset4']);
		endif;
		return self::$constructors[$name];
	}
	static public function create(string $name,array $dictionary = array()) : Instance {
		$tl = self::constructor($name) ?? throw new \Exception('The constructor '.$name.' not found !');
		return $tl->create($dictionary);
	}
	static public function all() : \Generator {
		self::$blob ?? self::load();
		foreach(array('methods'=>'offset3','constructors'=>'offset4') as $count => $base):
			$offsets = array();
			for($i = 0;$i < self::$header[$count];$i++):
				$offsets []= unpack('V',self::$blob,self::$header[$base] + ($i << 3) + 4)[true];
			endfor;
			sort($offsets);
			foreach($offsets as $offset):
				yield self::record($offset);
			endforeach;
		endforeach;
	}
	static private function layers() : array {
		self::$blob ?? self::load();
		if(empty(self::$layers)):
			for($i = 0;$i < self::$header['sources'];$i++):
				$source = unpack('vname/vreserved/Vlayer',self::$blob,self::$header['offset1'] + ($i << 3));
				self::$layers[self::string($source['name'])] = $source['layer'];
			endfor;
		endif;
		return self::$layers;
	}
	static private function search(string $name,int $count,int $base) : ? Descriptor {
		$key = strtolower($name);
		$hash = crc32($key);
		$low = 0;
		$high = $count;
		while($low < $high):
			$middle = ($low + $high) >> 1;
			if(unpack('V',self::$blob,$base + ($middle << 3))[true] < $hash):
				$low = $middle + 1;
			else:
				$high = $middle;
			endif;
		endwhile;
		for($i = $low;$i < $count;$i++):
			$entry = unpack('Vhash/Voffset',self::$blob,$base + ($i << 3));
			if($entry['hash'] !== $hash):
				break;
			endif;
			$tl = self::record($entry['offset']);
			if(strtolower($tl->name) === $key):
				return $tl;
			endif;
		endfor;
		return null;
	}
	static private function record(int $offset) : Descriptor {
		if(array_key_exists($offset,self::$records) === false):
			$position = self::$header['offset7'] + $offset;
			$head = unpack('Vid/Cfunction/Ccount/vlayer/vname/vpredicate/vtype/Cresult',self::$blob,$position);
			$position += 15;
			$result = $head['result'] > 0 ? self::code($position) : null;
			$fields = array();
			$params = array();
			for($i = 0;$i < $head['count'];$i++):
				$field = unpack('vname/vtext/Cslot/Cbit',self::$blob,$position);
				$position += 6;
				list($opcode,$argument) = self::code($position);
				$name = self::string($field['name']);
				$fields []= array($opcode,$name,$field['slot'],$field['slot'] === 0xff ? 0 : 1 << $field['bit'],$argument);
				$params[$name] = self::string($field['text']);
			endfor;
			self::$records[$offset] = new Descriptor($head['id'],self::string($head['name']),self::string($head['predicate']),self::string($head['type']),boolval($head['function']),$head['layer'],$fields,$params,$result);
		endif;
		return self::$records[$offset];
	}
	static private function code(int & $position) : array {
		$opcode = ord(self::$blob[$position++]);
		switch($opcode):
			case Opcode::FLAGS:
				return array($opcode,ord(self::$blob[$position++]));
			case Opcode::VECTOR:
			case Opcode::BAREVECTOR:
				return array($opcode,self::code($position));
			case Opcode::BARE:
				$position += 4;
				return array($opcode,unpack('V',self::$blob,$position - 4)[true]);
			default:
				return array($opcode,null);
		endswitch;
	}
	static private function string(int $index) : string {
		if(array_key_exists($index,self::$strings) === false):
			$range = unpack('Vfrom/Vto',self::$blob,self::$header['offset5'] + ($index << 2));
			self::$strings[$index] = substr(self::$blob,self::$header['offset6'] + $range['from'],$range['to'] - $range['from']);
		endif;
		return self::$strings[$index];
	}
}

?>