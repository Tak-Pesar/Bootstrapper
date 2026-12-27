<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tools;

use Tak\Liveproto\Compiler\SyntaxError;

final class Archive {
	public const int VERSION = 1;

	public readonly string $root;
	private ? array $cache = null;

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
		return dirname($this->root).DIRECTORY_SEPARATOR.str_replace(chr(47),DIRECTORY_SEPARATOR,$this->path($layer,$revision));
	}
	public function snapshots() : array {
		if(is_null($this->cache)):
			$this->cache = array();
			$folder = $this->root.DIRECTORY_SEPARATOR.'layers';
			foreach(self::numbers($folder) as $layer):
				$this->cache []= $this->read($layer,1);
				foreach(self::numbers($folder.DIRECTORY_SEPARATOR.$layer.DIRECTORY_SEPARATOR.'revisions') as $revision):
					$this->cache []= $this->read($layer,$revision);
				endforeach;
			endforeach;
		endif;
		return $this->cache;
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
	public function store(array $metadata,array $contents,? string $imported = null) : Snapshot {
		$layer = intval($metadata['layer']);
		$previous = $this->layers()[$layer] ?? null;
		$revision = is_null($previous) ? 1 : $previous->revision + 1;
		$folder = $this->folder($layer,$revision);
		if(file_exists($folder)):
			throw new \RuntimeException('The snapshot '.$this->path($layer,$revision).' already exists and is never overwritten');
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
			'evidence'=>$metadata['evidence'],
			'files'=>$metadata['files']
		);
		mkdir($folder,0777,true);
		foreach($contents as $name => $content):
			self::put($folder.DIRECTORY_SEPARATOR.$name,$content);
		endforeach;
		self::put($folder.DIRECTORY_SEPARATOR.'metadata.json',self::encode($metadata));
		$this->cache = null;
		return $this->read($layer,$revision);
	}
	public function index() : array {
		$layers = $this->layers();
		return array(
			'version'=>self::VERSION,
			'latest'=>empty($layers) ? null : array_key_last($layers),
			'count'=>count($layers),
			'missing'=>$this->missing(),
			'layers'=>array_map(fn(Snapshot $snapshot) : array => array(
				'layer'=>$snapshot->layer,
				'revision'=>$snapshot->revision,
				'path'=>$snapshot->path,
				'repository'=>$snapshot->repository,
				'commit'=>$snapshot->metadata['commit'],
				'date'=>$snapshot->metadata['date'],
				'files'=>array_column($snapshot->metadata['files'],'sha256','name')
			),$this->snapshots())
		);
	}
	public function write() : bool {
		return self::put($this->root.DIRECTORY_SEPARATOR.'index.json',self::encode($this->index()));
	}
	public function verify() : array {
		$problems = array();
		$folder = $this->root.DIRECTORY_SEPARATOR.'layers';
		foreach(is_dir($folder) ? self::entries($folder) : array() as $entry):
			if(ctype_digit($entry) === false or strval(intval($entry)) !== $entry or is_dir($folder.DIRECTORY_SEPARATOR.$entry) === false):
				$problems []= 'Unexpected entry '.basename($this->root).'/layers/'.$entry;
			endif;
		endforeach;
		try {
			$snapshots = $this->snapshots();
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
			if(intval($snapshot->metadata['layer'] ?? 0) !== $snapshot->layer or $snapshot->path !== $this->path($snapshot->layer,$snapshot->revision)):
				$problems []= $snapshot->path.' does not match the layer of its metadata';
			endif;
			$allowed = array_merge($snapshot->names(),array('metadata.json'),$snapshot->revision === 1 ? array('revisions') : array());
			foreach(array_diff(self::entries($snapshot->folder),$allowed) as $entry):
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
				if(preg_match_all(Origin::COMMENT,$snapshot->main(),$matches) > 0 and max(array_map(intval(...),$matches[1])) !== $snapshot->layer):
					$problems []= $snapshot->path.' declares layer '.max(array_map(intval(...),$matches[1]));
				endif;
				$snapshot->documents();
			} catch(SyntaxError | \RuntimeException $error){
				$problems []= $snapshot->path.' : '.$error->getMessage();
			}
		endforeach;
		$index = @file_get_contents($this->root.DIRECTORY_SEPARATOR.'index.json');
		if($index !== self::encode($this->index())):
			$problems []= basename($this->root).'/index.json is out of date';
		endif;
		return $problems;
	}
	private function read(int $layer,int $revision) : Snapshot {
		$file = $this->folder($layer,$revision).DIRECTORY_SEPARATOR.'metadata.json';
		$content = @file_get_contents($file);
		$metadata = is_string($content) ? json_decode($content,true) : null;
		if(is_array($metadata) === false or is_array($metadata['files'] ?? null) === false or empty($metadata['files'])):
			throw new \RuntimeException('The metadata of '.$this->path($layer,$revision).' is missing or malformed');
		endif;
		return new Snapshot($this->folder($layer,$revision),$this->path($layer,$revision),$metadata);
	}
}

?>