<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

final class Descriptions {
	public function __construct(private array $data = array()){
		foreach(array(Kind::METHOD->value,Kind::CONSTRUCTOR->value,Kind::TYPE->value,'errors') as $section):
			$this->data[$section] = is_array($this->data[$section] ?? null) ? $this->data[$section] : array();
		endforeach;
	}
	static public function load(string $path) : self {
		if(is_file($path) === false):
			return new self();
		endif;
		$content = @file_get_contents($path);
		$data = is_string($content) ? json_decode($content,true) : null;
		return is_array($data) ? new self($data) : throw new \RuntimeException('The descriptions file '.$path.' is not a valid json file');
	}
	public function of(Kind $kind,string $name) : string {
		return self::clean($this->data[$kind->value][$name]['description'] ?? null);
	}
	public function parameter(Kind $kind,string $name,string $parameter) : string {
		return self::clean($this->data[$kind->value][$name]['params'][$parameter] ?? null);
	}
	public function errors(string $method) : array {
		$errors = array();
		foreach($this->data[Kind::METHOD->value][$method]['errors'] ?? array() as $key):
			list($code,$name) = explode(chr(32),strval($key),2) + array(1=>strval(null));
			$errors []= array('code'=>intval($code),'name'=>$name,'description'=>self::clean($this->data['errors'][$key] ?? null));
		endforeach;
		return $errors;
	}
	static public function clean(mixed $text) : string {
		return is_string($text) ? trim(preg_replace('~\s+~u',chr(32),str_replace('»',strval(null),$text))) : strval(null);
	}
	public function entry(Kind $kind,string $name) : array {
		$entry = $this->data[$kind->value][$name] ?? array();
		return array('entry'=>$entry,'errors'=>array_intersect_key($this->data['errors'],array_flip($entry['errors'] ?? array())));
	}
	public function has(Kind $kind,string $name) : bool {
		return array_key_exists($name,$this->data[$kind->value]);
	}
	public function put(Kind $kind,string $name,string $description,array $parameters = array(),array $errors = array()) : void {
		$entry = array();
		if($description !== strval(null)):
			$entry['description'] = $description;
		endif;
		$parameters = array_filter($parameters,fn(mixed $text) : bool => is_string($text) and $text !== strval(null));
		if(empty($parameters) === false):
			$entry['params'] = $parameters;
		endif;
		foreach($errors as $error):
			$key = $error['code'].chr(32).$error['name'];
			$this->data['errors'][$key] = $error['description'];
			$entry['errors'] []= $key;
		endforeach;
		if(empty($entry)):
			unset($this->data[$kind->value][$name]);
		else:
			$this->data[$kind->value][$name] = $entry;
		endif;
	}
	public function prune(Catalog $catalog) : int {
		$removed = 0;
		foreach(array(Kind::METHOD,Kind::CONSTRUCTOR,Kind::TYPE) as $kind):
			foreach(array_keys($this->data[$kind->value]) as $name):
				if($catalog->has($kind,strval($name)) === false):
					unset($this->data[$kind->value][$name]);
					$removed++;
				endif;
			endforeach;
		endforeach;
		$used = array();
		foreach($this->data[Kind::METHOD->value] as $entry):
			$used += array_flip($entry['errors'] ?? array());
		endforeach;
		$this->data['errors'] = array_intersect_key($this->data['errors'],$used);
		return $removed;
	}
	public function encode() : string {
		$data = $this->data;
		foreach($data as $section => $entries):
			ksort($entries,SORT_STRING);
			$data[$section] = $entries;
		endforeach;
		ksort($data,SORT_STRING);
		return str_replace(str_repeat(chr(32),4),chr(9),json_encode($data,JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)).chr(10);
	}
}

?>