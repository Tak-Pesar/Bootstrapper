<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

final class History {
	public const array SECTIONS = array('methods'=>Kind::METHOD,'constructors'=>Kind::CONSTRUCTOR,'types'=>Kind::TYPE);
	public const array CHANGES = array('added','changed','removed');
	public const string FORMAT = 'tl';

	public array $layers = array();
	public array $missing = array();
	public int $latest = 0;

	private array $timeline = array();

	public function __construct(array $data = array()){
		foreach(is_array($data['layers'] ?? null) ? $data['layers'] : array() as $entry):
			if(is_array($entry) and is_int($entry['layer'] ?? null) and $entry['layer'] > 0):
				$this->layers[$entry['layer']] = $this->normalize($entry);
			endif;
		endforeach;
		ksort($this->layers);
		$this->missing = array_values(array_unique(array_filter(is_array($data['missing'] ?? null) ? $data['missing'] : array(),is_int(...))));
		sort($this->missing);
		$this->latest = max(intval($data['latest'] ?? 0),intval(array_key_last($this->layers)));
		foreach($this->layers as $number => $layer):
			foreach(self::SECTIONS as $section => $kind):
				foreach(self::CHANGES as $change):
					foreach($layer['changes'][$section][$change] as $item):
						$this->timeline[$kind->value][$item['name']] []= array('layer'=>$number,'change'=>$change);
					endforeach;
				endforeach;
			endforeach;
		endforeach;
	}
	static public function load(string $path) : self {
		if(is_file($path) === false):
			return new self();
		endif;
		$content = @file_get_contents($path);
		$data = is_string($content) ? json_decode($content,true) : null;
		return is_array($data) ? new self($data) : throw new \RuntimeException('The changelog file '.$path.' is not a valid json file');
	}
	public function timeline(Kind $kind,string $name) : array {
		return $this->timeline[$kind->value][$name] ?? array();
	}
	public function bridge(int $layer) : ? int {
		$entry = $this->layers[$layer];
		$previous = $this->layers[$entry['previous'] ?? 0] ?? null;
		if(is_null($previous) or $entry['compared'] === self::FORMAT or $entry['format'] === $previous['format']):
			return null;
		endif;
		return $entry['format'] === self::FORMAT ? $previous['layer'] : $layer;
	}
	public function clients(int $layer) : array {
		$entry = $this->layers[$layer];
		$origin = $this->layers[$entry['previous'] ?? 0]['source']['repository'] ?? null;
		$current = $entry['source']['repository'] ?? null;
		return (is_null($origin) or is_null($current) or $origin === $current or is_null($this->bridge($layer)) === false) ? array() : array($origin,$current);
	}
	public function counts(int $layer) : array {
		$counts = array();
		foreach(self::SECTIONS as $section => $kind):
			foreach(self::CHANGES as $change):
				$counts[$section][$change] = count($this->layers[$layer]['changes'][$section][$change]);
			endforeach;
		endforeach;
		return $counts;
	}
	public function total(int $layer) : int {
		return array_sum(array_map(array_sum(...),$this->counts($layer)));
	}
	private function normalize(array $entry) : array {
		$changes = array();
		foreach(self::SECTIONS as $section => $kind):
			foreach(self::CHANGES as $change):
				$items = array();
				foreach(is_array($entry['changes'][$section][$change] ?? null) ? $entry['changes'][$section][$change] : array() as $item):
					if(is_string($item)):
						$items []= array('name'=>$item);
					elseif(is_array($item) and is_string($item['name'] ?? null)):
						$items []= $item;
					endif;
				endforeach;
				usort($items,fn(array $first,array $second) : int => Catalog::compare($first['name'],$second['name']));
				$changes[$section][$change] = $items;
			endforeach;
		endforeach;
		$source = is_array($entry['source'] ?? null) ? array_filter($entry['source'],is_string(...)) : array();
		return array(
			'layer'=>$entry['layer'],
			'previous'=>is_int($entry['previous'] ?? null) ? $entry['previous'] : null,
			'date'=>is_string($entry['date'] ?? null) ? $entry['date'] : null,
			'format'=>is_string($entry['format'] ?? null) ? $entry['format'] : self::FORMAT,
			'compared'=>is_string($entry['compared'] ?? null) ? $entry['compared'] : self::FORMAT,
			'source'=>$source,
			'files'=>array_values(array_filter(is_array($entry['files'] ?? null) ? $entry['files'] : array(),is_string(...))),
			'path'=>is_string($entry['path'] ?? null) ? $entry['path'] : null,
			'changes'=>$changes
		);
	}
}

?>