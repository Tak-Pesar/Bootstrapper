<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

final class Descriptions {
	public const array ACCESS = array('users','bots','both');
	private const array SECTIONS = array('method','constructor','type','errors','checked');

	public function __construct(private array $data = array()){
		foreach(self::SECTIONS as $section):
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
	static public function clean(mixed $text) : string {
		return is_string($text) ? trim(preg_replace('~\s+~u',chr(32),str_replace('»',strval(null),$text))) : strval(null);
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
	public function access(string $method) : ? string {
		$access = $this->data[Kind::METHOD->value][$method]['access'] ?? null;
		return in_array($access,self::ACCESS,true) ? $access : null;
	}
	public function business(string $method) : bool {
		return ($this->data[Kind::METHOD->value][$method]['business'] ?? false) === true;
	}
	public function entry(Kind $kind,string $name) : array {
		$entry = $this->data[$kind->value][$name] ?? array();
		return array('entry'=>$entry,'errors'=>array_intersect_key($this->data['errors'],array_flip($entry['errors'] ?? array())));
	}
	public function has(Kind $kind,string $name) : bool {
		return array_key_exists($name,$this->data[$kind->value]);
	}
	public function complete(Kind $kind,string $name) : bool {
		return $this->of($kind,$name) !== strval(null) and ($kind !== Kind::METHOD or is_null($this->access($name)) === false);
	}
	public function checked(Kind $kind,string $name) : int {
		return intval($this->data['checked'][$kind->value][$name] ?? 0);
	}
	public function check(Kind $kind,string $name,int $layer) : void {
		if($this->complete($kind,$name)):
			unset($this->data['checked'][$kind->value][$name]);
		else:
			$this->data['checked'][$kind->value][$name] = $layer;
		endif;
	}
	public function put(Kind $kind,string $name,string $description,array $parameters = array(),array $errors = array(),? string $access = null,bool $business = false) : void {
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
		if($kind === Kind::METHOD and in_array($access,self::ACCESS,true)):
			$entry['access'] = $access;
		endif;
		if($kind === Kind::METHOD and $business):
			$entry['business'] = true;
		endif;
		if(empty($entry)):
			unset($this->data[$kind->value][$name]);
		else:
			$this->data[$kind->value][$name] = $entry;
		endif;
	}
	public function merge(Kind $kind,string $name,array $info) : bool {
		$before = $this->entry($kind,$name);
		$entry = $before['entry'];
		$errors = array();
		foreach($entry['errors'] ?? array() as $key):
			list($code,$error) = explode(chr(32),strval($key),2) + array(1=>strval(null));
			$errors []= array('code'=>intval($code),'name'=>$error,'description'=>strval($before['errors'][$key] ?? null));
		endforeach;
		$access = $info['access'] ?? null;
		$this->put(
			$kind,
			$name,
			strval($info['description'] ?? null) === strval(null) ? strval($entry['description'] ?? null) : $info['description'],
			empty($info['params']) ? ($entry['params'] ?? array()) : $info['params'],
			empty($info['errors']) ? $errors : $info['errors'],
			is_null($access) ? ($entry['access'] ?? null) : $access,
			boolval(is_null($access) ? ($entry['business'] ?? false) : ($info['business'] ?? false))
		);
		return $before !== $this->entry($kind,$name);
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
			foreach(array_keys($this->data['checked'][$kind->value] ?? array()) as $name):
				if($catalog->has($kind,strval($name)) === false):
					unset($this->data['checked'][$kind->value][$name]);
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
		$data = array();
		foreach(self::SECTIONS as $section):
			$entries = $this->data[$section];
			if($section === 'checked'):
				$entries = array_filter(array_map(fn(mixed $names) : array => is_array($names) ? $names : array(),$entries));
				array_walk($entries,fn(array & $names) : bool => ksort($names,SORT_STRING));
				if(empty($entries)):
					continue;
				endif;
			endif;
			ksort($entries,SORT_STRING);
			$data[$section] = $entries;
		endforeach;
		ksort($data,SORT_STRING);
		return str_replace(str_repeat(chr(32),4),chr(9),json_encode($data,JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)).chr(10);
	}
}

?>