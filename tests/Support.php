<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Compiler\Compiler;

use Tak\Liveproto\Compiler\Analyzer;

use Tak\Liveproto\Compiler\Combinator;

use Tak\Liveproto\Compiler\Program;

use Tak\Liveproto\Compiler\Ast\Type;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\Descriptor;

use Tak\Liveproto\Tl\Opcode;

use Tak\Liveproto\Tl\Generator;

use Tak\Liveproto\Utils\Instance;

use Tak\Liveproto\Utils\Binary;

final class Skipped extends \Exception {
}

final class Failed extends \Exception {
}

final readonly class Node {
	public function __construct(public string $name,public bool $function,public array $fields){
	}
}

abstract class Suite {
	static public array $tests = array();
	static public int $assertions = 0;

	static private ? string $folder = null;
	static private array $artifacts = array();

	static public function folder() : string {
		if(is_null(self::$folder)):
			self::$folder = sys_get_temp_dir().DIRECTORY_SEPARATOR.'liveproto-tl-'.getmypid().chr(45).bin2hex(random_bytes(3));
			mkdir(self::$folder,0777,true);
			register_shutdown_function(self::remove(...),self::$folder);
		endif;
		return self::$folder;
	}
	static public function remove(string $path) : void {
		if(is_dir($path) and is_link($path) === false):
			foreach(array_diff(scandir($path),array(chr(46),chr(46).chr(46))) as $item):
				self::remove($path.DIRECTORY_SEPARATOR.$item);
			endforeach;
			rmdir($path);
		elseif(file_exists($path) or is_link($path)):
			unlink($path);
		endif;
	}
	static public function sources(string $kind = 'real') : array {
		return $kind === 'edge' ? array(__DIR__.DIRECTORY_SEPARATOR.'fixtures'.DIRECTORY_SEPARATOR.'edge.tl') : Compiler::sources();
	}
	static public function contents(string $kind = 'real') : array {
		$contents = array();
		foreach(self::sources($kind) as $source):
			$contents[basename($source)] = file_get_contents($source);
		endforeach;
		return $contents;
	}
	static public function program(string $kind = 'real') : Program {
		static $programs = array();
		return $programs[$kind] ??= Analyzer::check(...Compiler::parse(self::contents($kind)));
	}
	static public function schema(string $kind = 'real',int $flags = 0) : string {
		$key = $kind.chr(46).$flags;
		if(array_key_exists($key,self::$artifacts) === false):
			self::$artifacts[$key] = self::folder().DIRECTORY_SEPARATOR.$key.'.bin';
			Compiler::build(self::$artifacts[$key],self::sources($kind),$flags);
		endif;
		Schema::load(self::$artifacts[$key]);
		return self::$artifacts[$key];
	}
	static public function modern() : bool {
		return method_exists(Binary::class,'readFields');
	}
}

abstract class Legacy {
	static public ? string $reuse = null;

	static private ? string $folder = null;

	static public function folder() : string {
		if(is_null(self::$folder)):
			$folder = self::$reuse ?? Suite::folder().DIRECTORY_SEPARATOR.'legacy';
			if(is_dir($folder.DIRECTORY_SEPARATOR.'Types') === false):
				if(defined('TLPATH') or class_exists(Generator::class,false)):
					skip('the legacy generator is already bound to another folder');
				endif;
				is_dir($folder) || mkdir($folder,0777,true);
				putenv('TLPATH='.$folder);
				$_ENV['TLPATH'] = $folder;
				Generator::$registry = boolval(Suite::modern() === false);
				Generator::start();
			endif;
			spl_autoload_register(function(string $class) use($folder) : void {
				$prefix = 'Tak\\Liveproto\\Tl\\';
				if(str_starts_with($class,$prefix.'Types\\') or str_starts_with($class,$prefix.'Functions\\') or ($class === $prefix.'All' and Suite::modern() === false)):
					$file = $folder.DIRECTORY_SEPARATOR.str_replace(chr(92),DIRECTORY_SEPARATOR,substr($class,strlen($prefix))).'.php';
					if(is_file($file)):
						require $file;
					endif;
				endif;
			},true,true);
			self::$folder = $folder;
		endif;
		return self::$folder;
	}
	static public function files(? string $folder = null) : array {
		$folder ??= self::folder();
		$files = array();
		$iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($folder,\FilesystemIterator::SKIP_DOTS));
		foreach($iterator as $file):
			$files[substr($file->getPathname(),strlen($folder) + 1)] = $file->getSize();
		endforeach;
		ksort($files,SORT_STRING);
		return $files;
	}
	static public function create(Descriptor $tl,array $dictionary = array()) : Instance {
		self::folder();
		return new ($tl->class())($dictionary);
	}
	static public function decode(string $data) : object {
		$reader = new Binary();
		$reader->write($data);
		return $reader->readObject();
	}
}

final class Reference {
	static public function parseFile(string $path) : array {
		$lines = explode(chr(10),file_get_contents($path));
		$type = 'constructors';
		$array = array();
		foreach($lines as $line):
			if(empty($line) === false):
				if(preg_match('~^---(?<type>\w+)---$~',$line,$match)):
					$type = ($match['type'] === 'functions') ? 'methods' : 'constructors';
				elseif(preg_match('~^(?<method>[\w.]+)\#(?<id>[0-9a-f]+)(?<args>.*)?\s=\s(?<response>[\w\d<>#.?]+);$~',$line,$match)):
					$key = ($type === 'methods') ? 'method' : 'predicate';
					$parameters = array();
					if(preg_match_all('~(?<bracketstart>\{)?(?<name>\w+):(?<type>[\w\d<>#.?!]+)(?<bracketend>\})?~',$match['args'],$args,PREG_SET_ORDER)):
						foreach($args as $arg):
							if(isset($arg['bracketstart'],$arg['bracketend']) === false):
								$parameters []= ['name'=>$arg['name'],'type'=>$arg['type']];
							endif;
						endforeach;
					endif;
					$array[$type] []= ['raw'=>$line,'id'=>strval(hexdec($match['id'])),$key=>$match['method'],'params'=>$parameters,'type'=>$match['response']];
				endif;
			endif;
		endforeach;
		return $array;
	}
	static public function parseType(string $type,bool $lowercase = true) : array {
		$data = array();
		if(preg_match('~(?:flags(?<number>\d+)?\.(?<index>\d+)\?)?(?<type>[\w.#]+(?:<(?<vector>.*)>)?)~',$type,$match)):
			$data['is_flag'] = boolval(strlen($match['index']) > 0);
			$data['flag_number'] = intval(strlen($match['number']) > 0 ? $match['number'] : $data['is_flag']);
			$data['flag_index'] = intval(strlen($match['index']) ? $match['index'] : -1);
			$data['flag_indicator'] = boolval($match['type'] === chr(35));
			$data['is_vector'] = isset($match['vector']);
			$data['type'] = strval(isset($match['vector']) ? $match['vector'] : $match['type']);
			if($lowercase):
				$data['type'] = strtolower($data['type']);
			endif;
		endif;
		return $data;
	}
}

final class Sampler {
	private const int DEPTH = 3;
	private const int UNREACHABLE = 1 << 20;

	private array $canonical = array();
	private array $types = array();
	private array $constructors = array();
	private array $costs = array();
	private ? Combinator $leaf = null;

	public function __construct(Program $program){
		foreach($program->combinators as $combinator):
			$this->canonical[intval($combinator->function).chr(32).strtolower($combinator->name)] = $combinator;
		endforeach;
		foreach($this->canonical as $key => $combinator):
			if($combinator->function === false):
				$this->types[$combinator->source][$combinator->declaration->result->name] []= $combinator;
				$this->constructors[$combinator->source][$combinator->predicate] = $combinator;
				$this->costs[$key] = self::UNREACHABLE;
				if(empty($combinator->fields) and in_array($combinator->type,array('Bool','True'),true) === false):
					$this->leaf ??= $combinator;
				endif;
			endif;
		endforeach;
		do {
			$changed = false;
			foreach($this->canonical as $key => $combinator):
				if($combinator->function === false):
					$cost = 1 + array_reduce($combinator->declaration->parameters,fn(int $carry,object $parameter) : int => is_null($parameter->flag) ? max($carry,$this->cost($parameter->type,$combinator)) : $carry,0);
					if($cost < $this->costs[$key]):
						$this->costs[$key] = $cost;
						$changed = true;
					endif;
				endif;
			endforeach;
		} while($changed);
	}
	public function combinators() : array {
		return array_values($this->canonical);
	}
	public function isLegacySafe(mixed $value) : bool {
		if($value instanceof Node):
			foreach($this->canonical[intval($value->function).chr(32).strtolower($value->name)]->fields as $field):
				$code = $field->code;
				while(is_array($code)):
					if($code[false] === Opcode::BARE or $code[false] === Opcode::BAREVECTOR):
						return false;
					endif;
					$code = $code[true];
				endwhile;
			endforeach;
			return $this->isLegacySafe($value->fields);
		elseif(is_array($value)):
			return array_all($value,$this->isLegacySafe(...));
		else:
			return true;
		endif;
	}
	public function sample(Combinator $combinator,int $depth = 0) : Node {
		$groups = array();
		$fields = array();
		foreach($combinator->declaration->parameters as $parameter):
			if($parameter->type->isNat()):
				continue;
			endif;
			if(is_null($parameter->flag) === false):
				$group = $parameter->flag.chr(46).$parameter->bit;
				$groups[$group] ??= $this->present($combinator,$parameter->flag,$parameter->bit,$depth);
				if($groups[$group] === false):
					continue;
				endif;
			endif;
			$fields[$parameter->name] = $this->value($parameter->type,$combinator,$depth);
		endforeach;
		return new Node($combinator->name,$combinator->function,$fields);
	}
	public function build(mixed $value,callable $factory) : mixed {
		if($value instanceof Node):
			return $factory($value->name,$value->function,array_map(fn(mixed $item) : mixed => $this->build($item,$factory),$value->fields));
		elseif(is_array($value)):
			return array_map(fn(mixed $item) : mixed => $this->build($item,$factory),$value);
		else:
			return $value;
		endif;
	}
	private function present(Combinator $combinator,string $flag,int $bit,int $depth) : bool {
		if($depth >= self::DEPTH):
			foreach($combinator->declaration->parameters as $parameter):
				if($parameter->flag === $flag and $parameter->bit === $bit and $this->heavy($parameter->type,$combinator)):
					return false;
				endif;
			endforeach;
		endif;
		return boolval(mt_rand(0,1));
	}
	private function heavy(Type $type,Combinator $combinator) : bool {
		if($type->name === 'Vector' or $type->name === 'vector'):
			return false;
		else:
			return array_key_exists($type->name,Opcode::PRIMITIVES) === false or $type->name === 'Object';
		endif;
	}
	private function cost(Type $type,Combinator $combinator) : int {
		$name = $type->name;
		if($type->isNat() or $name === 'Vector' or $name === 'vector' or array_key_exists($name,Opcode::PRIMITIVES) or array_key_exists($name,$combinator->declaration->variables)):
			return 0;
		else:
			return min(array_map(fn(Combinator $candidate) : int => $this->costs[chr(48).chr(32).strtolower($candidate->name)],$this->candidates($type,$combinator)));
		endif;
	}
	private function candidates(Type $type,Combinator $combinator) : array {
		$space = $combinator->declaration->space();
		$table = ($type->bare === false and $type->isBare()) ? $this->constructors : $this->types;
		$names = (is_null($space) or str_contains($type->name,chr(46))) ? array($type->name) : array($type->name,$space.chr(46).$type->name);
		$found = null;
		foreach($names as $name):
			$found ??= $table[$combinator->source][$name] ?? null;
		endforeach;
		foreach($names as $name):
			foreach($table as $entries):
				$found ??= $entries[$name] ?? null;
			endforeach;
		endforeach;
		return is_array($found) ? $found : array($found);
	}
	private function value(Type $type,Combinator $combinator,int $depth) : mixed {
		$name = $type->name;
		if(array_key_exists($name,$combinator->declaration->variables) or $name === 'Object'):
			return $this->sample($this->leaf,$depth + 1);
		elseif($name === 'Vector' or $name === 'vector'):
			$items = array();
			for($i = mt_rand(0,$depth >= self::DEPTH ? 1 : 3);$i > 0;$i--):
				$items []= $this->value(current($type->arguments),$combinator,$depth + 1);
			endfor;
			return $items;
		endif;
		switch($name):
			case 'int':
				return mt_rand(0,9) === 0 ? 0xffffffff : mt_rand(0,0x7fffffff);
			case 'long':
				return (mt_rand(-0x80000000,0x7fffffff) << 32) | mt_rand(0,0xffffffff);
			case 'double':
				return mt_rand(-1 << 20,1 << 20) / 64;
			case 'int128':
			case 'int256':
			case 'int512':
				return gmp_strval(gmp_import($this->bytes(intval(substr($name,3)) >> 3)));
			case 'string':
			case 'bytes':
				return $this->bytes(array(0,1,2,3,4,7,8,21,253,254,255,256,300)[mt_rand(0,12)]);
			case 'Bool':
			case 'true':
				return $name === 'true' ? true : boolval(mt_rand(0,1));
		endswitch;
		$candidates = $this->candidates($type,$combinator);
		$costs = array_map(fn(Combinator $candidate) : int => $this->costs[chr(48).chr(32).strtolower($candidate->name)],$candidates);
		if($depth >= self::DEPTH):
			$chosen = $candidates[array_search(min($costs),$costs,true)];
		else:
			$reachable = array_values(array_filter($candidates,fn(Combinator $candidate) : bool => $this->costs[chr(48).chr(32).strtolower($candidate->name)] < self::UNREACHABLE));
			$chosen = $reachable[mt_rand(0,count($reachable) - 1)];
		endif;
		return $this->sample($chosen,$depth + 1);
	}
	private function bytes(int $length) : string {
		$bytes = strval(null);
		for($i = 0;$i < $length;$i++):
			$bytes .= chr(mt_rand(0,255));
		endfor;
		return $bytes;
	}
}

function test(string $name,callable $callback) : void {
	Suite::$tests[$name] = $callback;
}

function skip(string $reason) : never {
	throw new Skipped($reason);
}

function truthy(mixed $value,string $message = 'The value is not truthy') : void {
	Suite::$assertions++;
	$value || throw new Failed($message);
}

function same(mixed $expected,mixed $actual,string $message = 'The values are not identical') : void {
	Suite::$assertions++;
	if($expected !== $actual):
		throw new Failed($message.chr(10).'    expected : '.describe($expected).chr(10).'    actual   : '.describe($actual));
	endif;
}

function throws(string $class,callable $callback,? string $contains = null) : \Throwable {
	Suite::$assertions++;
	try {
		$callback();
	} catch(\Throwable $error){
		if($error instanceof $class === false):
			throw new Failed('Expected '.$class.' but '.get_class($error).' was thrown : '.$error->getMessage());
		elseif(is_null($contains) === false and str_contains($error->getMessage(),$contains) === false):
			throw new Failed('Expected the message of '.$class.' to contain `'.$contains.'` , got : '.$error->getMessage());
		endif;
		return $error;
	}
	throw new Failed('Expected '.$class.' but nothing was thrown');
}

function describe(mixed $value) : string {
	$text = (is_string($value) and preg_match('~[^\x20-\x7e]~',$value)) ? '0x'.bin2hex($value) : var_export($value,true);
	$text = preg_replace('~\s+~',chr(32),$text);
	return strlen($text) > 400 ? substr($text,0,400).' ...' : $text;
}

function normalize(mixed $value) : mixed {
	if($value instanceof Instance):
		return array_map(normalize(...),$value->toArray());
	elseif(is_array($value)):
		return array_map(normalize(...),$value);
	else:
		return $value;
	endif;
}

?>