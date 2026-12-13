<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Parser;

use Tak\Liveproto\Compiler\Lexer;

use Tak\Liveproto\Compiler\Parser;

use Tak\Liveproto\Compiler\SyntaxError;

use Tak\Liveproto\Compiler\Ast\Parameter;

use Tak\Liveproto\Tl\TLObject;

use function Tak\Asyncio\File\read;

use function Tak\Asyncio\File\write;

readonly class Tl {
	static public function parseFile(string $path,? string $json = null) : array {
		$document = Parser::fromString(read($path),basename($path));
		$array = array();
		foreach($document->declarations as $declaration):
			if(is_null($declaration->id) === false and $declaration->isPlain()):
				$type = $declaration->function ? 'methods' : 'constructors';
				$key = $declaration->function ? 'method' : 'predicate';
				$parameters = array_map(fn(Parameter $parameter) : array => ['name'=>$parameter->name,'type'=>$parameter->text],$declaration->parameters);
				$array[$type] []= ['raw'=>$declaration->text,'id'=>strval($declaration->id),$key=>$declaration->name,'params'=>$parameters,'type'=>$declaration->result->text];
			endif;
		endforeach;
		if(is_null($json) === false):
			$withtab = str_replace(str_repeat(chr(32),4),chr(9),json_encode($array,JSON_PRETTY_PRINT));
			write($json,$withtab);
		endif;
		return $array;
	}
	static function parseType(string $type,bool $lowercase = true) : array {
		static $cache = array();
		if(array_key_exists($type,$cache) === false):
			$data = array();
			try {
				$parameter = new Parser(new Lexer($type,'type'))->conditional();
				$vector = boolval(in_array($parameter->type->name,array('Vector','vector'),true) and count($parameter->type->arguments) === 1);
				$number = is_null($parameter->flag) ? strval(null) : substr($parameter->flag,strlen(rtrim($parameter->flag,'0123456789')));
				$data['is_flag'] = boolval(is_null($parameter->flag) === false);
				$data['flag_number'] = intval(strlen($number) > 0 ? $number : $data['is_flag']);
				$data['flag_index'] = intval(is_null($parameter->bit) ? -1 : $parameter->bit);
				$data['flag_indicator'] = $parameter->type->isNat();
				$data['is_vector'] = $vector;
				$data['type'] = strval($vector ? current($parameter->type->arguments)->text : $parameter->type->name);
			} catch(SyntaxError){
			}
			$cache[$type] = $data;
		endif;
		$data = $cache[$type];
		if($lowercase and isset($data['type'])):
			$data['type'] = strtolower($data['type']);
		endif;
		return $data;
	}
	static function parseDocComment(object $class) : array {
		$array = array();
		if($class instanceof TLObject):
			$tl = $class->getDescriptor();
			$array['return'] = $tl->type;
			$array['param'] = array();
			foreach($tl->order as $name):
				$parsed = self::parseType($tl->params[$name]);
				$array['param'][$name] = $parsed['is_vector'] ? 'Vector<'.$parsed['type'].'>' : $parsed['type'];
			endforeach;
			return $array;
		endif;
		$reflection = new \ReflectionClass($class);
		$docComment = $reflection->getDocComment();
		if(preg_match('~@return\s(?<return>.+)~',$docComment,$match)):
			$array['return'] = $match['return'];
		endif;
		if(preg_match('~@param\s(?<param>.+)~',$docComment,$match)):
			$split = explode(chr(32),$match['param']);
			for($i = 0;$i < count($split);$i += 2):
				$array['param'][$split[$i + 1]] = $split[$i];
			endfor;
		endif;
		return $array;
	}
	static function parseReturn(object $class) : string {
		if($class instanceof TLObject):
			return $class->getType();
		endif;
		$parsed = self::parseDocComment($class);
		return $parsed['return'] ?? throw new \RuntimeException('The return of object not found');
	}
	static function parseParam(object $class) : array {
		$parsed = self::parseDocComment($class);
		return $parsed['param'] ?? throw new \RuntimeException('The parameters of object not found');
	}
}

?>