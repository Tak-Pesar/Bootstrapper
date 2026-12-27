<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tools;

use Tak\Liveproto\Compiler\SyntaxError;

final class Archive {
	public const int VERSION = 1;

	public readonly string $root;
	private ? array $cache = null;
	private ? array $extra = null;

	public function __construct(? string $root = null){
		$this->root = rtrim($root ?? dirname(__DIR__).DIRECTORY_SEPARATOR.'schemas',DIRECTORY_SEPARATOR);
	}
	static public function encode(array $data) : string {
		$json = json_encode($data,JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
		return preg_replace_callback('~^(?: {4})+~m',fn(array $match) : string => str_repeat(chr(9),intdiv(strlen($match[0]),4)),$json).chr(10);
	}
	static public function put(string $file,string $content) : bool {
		if(is_file($file) and file_get_contents($file) === $content):
			return false;
		endif;
		is_dir(dirname($file)) || mkdir(dirname($file),0777,true);
		$temporary = $file.chr(46).bin2hex(random_bytes(4)).'.tmp';
		try {
			file_put_contents($temporary,$content,LOCK_EX) === strlen($content) || throw new \RuntimeException('Could not write '.$temporary);
			rename($temporary,$file) || throw new \RuntimeException('Could not move '.$temporary.' to '.$file);
		} catch(\Throwable $error){
			is_file($temporary) and unlink($temporary);
			throw $error;
		}
		return true;
	}
	static private function numbers(string $folder) : array {
		$numbers = is_dir($folder) ? array_map(intval(...),array_filter(scandir($folder),fn(string $entry) : bool => ctype_digit($entry) and is_dir($folder.DIRECTORY_SEPARATOR.$entry))) : array();
		sort($numbers);
		return $numbers;
	}
	static private function entries(string $folder) : array {
		return array_values(array_diff(scandir($folder),array(chr(46),chr(46).chr(46))));
	}
	public function path(int $layer,int $revision = 1) : string {
		return basename($this->root).'/layers/'.$layer.($revision > 1 ? '/revisions/'.$revision : strval(null));
	}
	public function folder(int $layer,int $revision = 1) : string {
		return $this->locate($this->path($layer,$revision));
	}
	public function reference(int $layer) : string {
		return basename($this->root).'/references/'.$layer;
	}
	public function locate(string $path) : string {
		return dirname($this->root).DIRECTORY_SEPARATOR.str_replace(chr(47),DIRECTORY_SEPARATOR,$path);
	}
	public function snapshots() : array {
		if(is_null($this->cache)):
			$this->cache = array();
			$folder = $this->root.DIRECTORY_SEPARATOR.'layers';
			foreach(self::numbers($folder) as $layer):
				$this->cache []= $this->read($this->path($layer));
				foreach(self::numbers($folder.DIRECTORY_SEPARATOR.$layer.DIRECTORY_SEPARATOR.'revisions') as $revision):
					$this->cache []= $this->read($this->path($layer,$revision));
				endforeach;
			endforeach;
		endif;
		return $this->cache;
	}
	public function references() : array {
		if(is_null($this->extra)):
			$this->extra = array();
			foreach(self::numbers($this->root.DIRECTORY_SEPARATOR.'references') as $layer):
				$this->extra[$layer] = $this->read($this->reference($layer));
			endforeach;
		endif;
		return $this->extra;
	}
	public function unreferenced() : array {
		$layers = array_values($this->layers());
		$wanted = array();
		foreach($layers as $index => $snapshot):
			if($snapshot->format() === 'json'):
				foreach(array_filter(array($layers[$index - 1] ?? null,$layers[$index + 1] ?? null)) as $neighbour):
					if($neighbour->format() !== 'json' and array_key_exists($neighbour->layer,$this->references()) === false):
						$wanted []= $neighbour->layer;
					endif;
				endforeach;
			endif;
		endforeach;
		sort($wanted);
		return array_values(array_unique($wanted));
	}
	public function layers() : array {
		$layers = array();
		foreach($this->snapshots() as $snapshot):
			$layers[$snapshot->layer] = $snapshot;
		endforeach;
		return $layers;
	}
	public function history(int $layer) : array {
		return array_values(array_filter($this->snapshots(),fn(Snapshot $snapshot) : bool => $snapshot->layer === $layer));
	}
	public function latest(? string $repository = null) : ? Snapshot {
		$layers = array_filter($this->layers(),fn(Snapshot $snapshot) : bool => is_null($repository) or $snapshot->repository === $repository);
		return empty($layers) ? null : end($layers);
	}
	public function missing() : array {
		$layers = $this->layers();
		return empty($layers) ? array() : array_values(array_diff(range(1,array_key_last($layers)),array_keys($layers)));
	}
	public function store(array $metadata,array $contents,? string $imported = null,bool $reference = false) : Snapshot {
		$layer = intval($metadata['layer']);
		$previous = $reference ? null : ($this->layers()[$layer] ?? null);
		$revision = is_null($previous) ? 1 : $previous->revision + 1;
		$path = $reference ? $this->reference($layer) : $this->path($layer,$revision);
		$folder = $this->locate($path);
		if(file_exists($folder)):
			throw new \RuntimeException('The snapshot '.$path.' already exists and is never overwritten');
		endif;
		if(array_column($metadata['files'],'name') !== array_keys($contents)):
			throw new \RuntimeException('The files of layer '.$layer.' do not match their metadata');
		endif;
		foreach($metadata['files'] as $file):
			$content = $contents[$file['name']];
			if(basename($file['name']) !== $file['name'] or in_array($file['name'],array('metadata.json','revisions'),true) or strlen($content) === 0):
				throw new \RuntimeException('The file '.$file['name'].' of layer '.$layer.' can not be archived');
			endif;
			if(hash('sha256',$content) !== $file['sha256'] or strlen($content) !== $file['size'] or sha1('blob '.strlen($content).chr(0).$content) !== $file['blob']):
				throw new \RuntimeException('The file '.$file['name'].' of layer '.$layer.' does not match its checksums');
			endif;
		endforeach;
		$metadata = array(
			'layer'=>$layer,
			'revision'=>$revision,
			'repository'=>$metadata['repository'],
			'branch'=>$metadata['branch'],
			'commit'=>$metadata['commit'],
			'date'=>$metadata['date'],
			'imported'=>$imported ?? gmdate('Y-m-d\TH:i:sP'),
			...array_filter(array('format'=>$metadata['format'] ?? null)),
			'evidence'=>$metadata['evidence'],
			'files'=>$metadata['files']
		);
		mkdir($folder,0777,true);
		foreach($contents as $name => $content):
			self::put($folder.DIRECTORY_SEPARATOR.$name,$content);
		endforeach;
		self::put($folder.DIRECTORY_SEPARATOR.'metadata.json',self::encode($metadata));
		$this->cache = null;
		$this->extra = null;
		return $this->read($path);
	}
	public function index() : array {
		$layers = $this->layers();
		return array(
			'version'=>self::VERSION,
			'latest'=>empty($layers) ? null : array_key_last($layers),
			'count'=>count($layers),
			'missing'=>$this->missing(),
			'layers'=>array_map(self::entry(...),$this->snapshots()),
			'references'=>array_map(self::entry(...),array_values($this->references()))
		);
	}
	static private function entry(Snapshot $snapshot) : array {
		return array(
			'layer'=>$snapshot->layer,
			'revision'=>$snapshot->revision,
			'path'=>$snapshot->path,
			'format'=>$snapshot->format(),
			'repository'=>$snapshot->repository,
			'commit'=>$snapshot->metadata['commit'],
			'date'=>$snapshot->metadata['date'],
			'files'=>array_column($snapshot->metadata['files'],'sha256','name')
		);
	}
	public function write() : bool {
		return self::put($this->root.DIRECTORY_SEPARATOR.'index.json',self::encode($this->index()));
	}
	public function verify() : array {
		$problems = array();
		foreach(array('layers','references') as $name):
			$folder = $this->root.DIRECTORY_SEPARATOR.$name;
			foreach(is_dir($folder) ? self::entries($folder) : array() as $entry):
				if(ctype_digit($entry) === false or strval(intval($entry)) !== $entry or is_dir($folder.DIRECTORY_SEPARATOR.$entry) === false):
					$problems []= 'Unexpected entry '.basename($this->root).chr(47).$name.chr(47).$entry;
				endif;
			endforeach;
		endforeach;
		try {
			$snapshots = $this->snapshots();
			$references = $this->references();
		} catch(\Throwable $error){
			return array(...$problems,$error->getMessage());
		}
		$revisions = array();
		foreach($snapshots as $snapshot):
			$expected = ($revisions[$snapshot->layer] ?? 0) + 1;
			$revisions[$snapshot->layer] = $snapshot->revision;
			if($snapshot->revision !== $expected):
				$problems []= $snapshot->path.' is revision '.$snapshot->revision.' , revision '.$expected.' is missing';
			endif;
			array_push($problems,...$this->check($snapshot,$this->path($snapshot->layer,$snapshot->revision),$snapshot->revision === 1 ? array('revisions') : array()));
		endforeach;
		foreach($references as $snapshot):
			array_push($problems,...$this->check($snapshot,$this->reference($snapshot->layer),array()));
			if($snapshot->format() !== 'json' or array_key_exists($snapshot->layer,$revisions) === false):
				$problems []= $snapshot->path.' is not the JSON schema of an archived layer';
			endif;
		endforeach;
		$index = @file_get_contents($this->root.DIRECTORY_SEPARATOR.'index.json');
		if($index !== self::encode($this->index())):
			$problems []= basename($this->root).'/index.json is out of date';
		endif;
		return $problems;
	}
	private function check(Snapshot $snapshot,string $path,array $folders) : array {
		$problems = array();
		if(intval($snapshot->metadata['layer'] ?? 0) !== $snapshot->layer or $snapshot->path !== $path):
			$problems []= $snapshot->path.' does not match the layer of its metadata';
		endif;
		foreach(array_diff(self::entries($snapshot->folder),$snapshot->names(),array('metadata.json'),$folders) as $entry):
			$problems []= 'Unexpected entry '.$snapshot->path.chr(47).$entry;
		endforeach;
		foreach($snapshot->metadata['files'] as $file):
			$content = @file_get_contents($snapshot->folder.DIRECTORY_SEPARATOR.$file['name']);
			if(is_string($content) === false):
				$problems []= $snapshot->path.chr(47).$file['name'].' is missing';
			elseif(strlen($content) !== $file['size'] or hash('sha256',$content) !== $file['sha256'] or sha1('blob '.strlen($content).chr(0).$content) !== $file['blob']):
				$problems []= $snapshot->path.chr(47).$file['name'].' does not match its checksums';
			endif;
		endforeach;
		try {
			if($snapshot->format() === 'json' and $snapshot->names() !== array($snapshot->layer.'.json')):
				$problems []= $snapshot->path.' does not hold '.$snapshot->layer.'.json';
			endif;
			if(preg_match_all(Origin::COMMENT,$snapshot->main(),$matches) > 0 and max(array_map(intval(...),$matches[1])) !== $snapshot->layer):
				$problems []= $snapshot->path.' declares layer '.max(array_map(intval(...),$matches[1]));
			endif;
			$snapshot->documents();
		} catch(SyntaxError | \RuntimeException $error){
			$problems []= $snapshot->path.' : '.$error->getMessage();
		}
		return $problems;
	}
	private function read(string $path) : Snapshot {
		$content = @file_get_contents($this->locate($path).DIRECTORY_SEPARATOR.'metadata.json');
		$metadata = is_string($content) ? json_decode($content,true) : null;
		if(is_array($metadata) === false or is_array($metadata['files'] ?? null) === false or empty($metadata['files'])):
			throw new \RuntimeException('The metadata of '.$path.' is missing or malformed');
		endif;
		return new Snapshot($this->locate($path),$path,$metadata);
	}
}

?>