<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tools;

use Tak\Liveproto\Compiler\Compiler;

use Tak\Liveproto\Compiler\SyntaxError;

final class Sync {
	public array $rejected = array();

	private array $temporary = array();
	private readonly string $imported;

	public function __construct(private readonly Archive $archive,private array $clones = array(),? string $imported = null){
		$this->imported = $imported ?? gmdate('Y-m-d\TH:i:sP');
	}
	public function __destruct(){
		array_map(self::remove(...),$this->temporary);
	}
	static private function sums(array $metadata) : array {
		return array_column($metadata['files'],'sha256','name');
	}
	static private function remove(string $path) : void {
		if(is_dir($path) and is_link($path) === false):
			foreach(array_diff(scandir($path),array(chr(46),chr(46).chr(46))) as $item):
				self::remove($path.DIRECTORY_SEPARATOR.$item);
			endforeach;
			rmdir($path);
		elseif(file_exists($path) or is_link($path)):
			chmod($path,0666);
			unlink($path);
		endif;
	}
	public function run() : array {
		$added = array();
		$origins = Origin::all();
		$floor = $this->archive->latest()?->layer ?? 0;
		foreach(array_filter($origins,fn(Origin $origin) : bool => $origin->primary) as $origin):
			$miner = new Miner($this->git($origin),$origin);
			foreach($miner->scan($this->archive->latest($origin->repository)?->metadata['commit']) as $layer => $state):
				$known = $this->archive->layers()[$layer] ?? null;
				if(is_null($known) or $state['mainline']):
					list($metadata,$contents) = $miner->describe($state);
					if(is_null($known) or $known->repository !== $origin->repository or self::sums($metadata) !== self::sums($known->metadata)):
						$added = array_merge($added,$this->store($metadata,$contents));
					endif;
				endif;
			endforeach;
		endforeach;
		$ceiling = max(array(0,...array_map(fn(Origin $origin) : int => $this->archive->latest($origin->repository)?->layer ?? 0,array_filter($origins,fn(Origin $origin) : bool => $origin->primary))));
		foreach(array_filter($origins,fn(Origin $origin) : bool => $origin->primary === false) as $origin):
			$gaps = array_filter($this->archive->missing(),fn(int $layer) : bool => $layer > min($floor,$this->archive->latest($origin->repository)?->layer ?? 0) and $layer < $ceiling);
			$miner = new Miner($this->git($origin),$origin);
			$current = $miner->current();
			foreach($miner->scan($this->archive->latest($origin->repository)?->metadata['commit']) as $layer => $state):
				$known = $this->archive->layers()[$layer] ?? null;
				if(is_null($known) ? ($layer > $ceiling or (in_array($layer,$gaps,true) and $layer < $current)) : ($known->repository === $origin->repository and $state['mainline'])):
					list($metadata,$contents) = $miner->describe($state);
					if(is_null($known) or self::sums($metadata) !== self::sums($known->metadata)):
						$added = array_merge($added,$this->store($metadata,$contents));
					endif;
				endif;
			endforeach;
		endforeach;
		$this->archive->write();
		usort($added,fn(Snapshot $first,Snapshot $second) : int => array($first->layer,$first->revision) <=> array($second->layer,$second->revision));
		return $added;
	}
	private function store(array $metadata,array $contents) : array {
		try {
			Compiler::parse($contents);
		} catch(SyntaxError $error){
			$this->rejected[$metadata['layer']] = 'Layer '.$metadata['layer'].' of '.$metadata['repository'].chr(64).substr($metadata['commit'],0,8).' was rejected : '.$error->getMessage();
			return array();
		}
		unset($this->rejected[$metadata['layer']]);
		return array($this->archive->store($metadata,$contents,$this->imported));
	}
	private function git(Origin $origin) : Git {
		if(array_key_exists($origin->repository,$this->clones) === false):
			$folder = sys_get_temp_dir().DIRECTORY_SEPARATOR.'liveproto-layers-'.getmypid().chr(45).bin2hex(random_bytes(3));
			$this->temporary []= $folder;
			$this->clones[$origin->repository] = Git::clone($origin->url(),$origin->branch,$folder)->folder;
		endif;
		return new Git($this->clones[$origin->repository]);
	}
}

?>