<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tools;

final class Json {
	private const array SECTIONS = array('constructors'=>'predicate','methods'=>'method');

	static public function convert(string $content) : string {
		$schema = json_decode($content,true);
		if(is_array($schema) === false or array_diff(array_keys(self::SECTIONS),array_keys($schema)) !== array()):
			throw new \RuntimeException('The JSON schema has no constructors and methods');
		endif;
		$lines = array();
		foreach(self::SECTIONS as $section => $key):
			if($section === 'methods'):
				array_push($lines,strval(null),'---functions---',strval(null));
			endif;
			foreach($schema[$section] as $entry):
				$lines []= self::line($entry,$key);
			endforeach;
		endforeach;
		return implode(chr(10),$lines).chr(10);
	}
	static private function line(mixed $entry,string $key) : string {
		if(is_array($entry) === false or is_string($entry[$key] ?? null) === false or is_string($entry['type'] ?? null) === false or is_array($entry['params'] ?? null) === false or is_numeric($entry['id'] ?? null) === false):
			throw new \RuntimeException('The JSON schema holds a malformed '.$key);
		endif;
		$parts = array($entry[$key].chr(35).dechex(intval($entry['id']) & 0xffffffff));
		$variables = array();
		$parameters = array();
		foreach($entry['params'] as $parameter):
			if(is_array($parameter) === false or is_string($parameter['name'] ?? null) === false or is_string($parameter['type'] ?? null) === false):
				throw new \RuntimeException('The JSON schema holds a malformed parameter of '.$entry[$key]);
			endif;
			if(preg_match('~!(\w+)$~',$parameter['type'],$match) === 1):
				$variables[$match[1]] = chr(123).$match[1].':Type'.chr(125);
			endif;
			$parameters []= $parameter['name'].chr(58).$parameter['type'];
		endforeach;
		if(empty($parameters) and preg_match('~^Vector (\w+)$~',$entry['type'],$match) === 1):
			array_push($parts,chr(123).$match[1].':Type'.chr(125),chr(35),chr(91),$match[1],chr(93));
		endif;
		array_push($parts,...array_values($variables),...$parameters);
		array_push($parts,chr(61),$entry['type'].chr(59));
		return implode(chr(32),$parts);
	}
}

?>