<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tools;

final class Git {
	private array $blobs = array();

	public function __construct(public readonly string $folder){
		is_dir($folder) || throw new \RuntimeException('The git repository '.$folder.' was not found');
	}
	static public function clone(string $url,string $branch,string $folder) : self {
		self::execute(array('git','clone','--quiet','--filter=blob:none','--no-checkout','--single-branch','--branch',$branch,$url,$folder));
		return new self($folder);
	}
	static public function execute(array $command,? string $folder = null,bool $strict = true) : ? string {
		$process = proc_open($command,array(1=>array('pipe','w'),2=>array('pipe','w')),$pipes,$folder);
		is_resource($process) || throw new \RuntimeException('Could not start '.implode(chr(32),$command));
		$output = stream_get_contents($pipes[1]);
		$error = stream_get_contents($pipes[2]);
		array_map(fclose(...),$pipes);
		if(proc_close($process) !== 0):
			return $strict ? throw new \RuntimeException(implode(chr(32),$command).' failed : '.trim($error)) : null;
		endif;
		return $output;
	}
	public function run(string ...$arguments) : string {
		return self::execute(array('git',...$arguments),$this->folder);
	}
	public function attempt(string ...$arguments) : ? string {
		return self::execute(array('git',...$arguments),$this->folder,false);
	}
	public function lines(string ...$arguments) : array {
		return array_values(array_filter(explode(chr(10),$this->run(...$arguments)),strlen(...)));
	}
	public function has(string $commit) : bool {
		return is_null($this->attempt('cat-file','-e',$commit.'^{commit}')) === false;
	}
	public function head() : string {
		return trim($this->run('rev-parse','HEAD'));
	}
	public function resolve(array $commits,array $paths) : void {
		foreach($commits as $commit):
			$missing = array_values(array_filter($paths,fn(string $path) : bool => array_key_exists($commit.chr(58).$path,$this->blobs) === false));
			if(empty($missing) === false):
				foreach($missing as $path):
					$this->blobs[$commit.chr(58).$path] = null;
				endforeach;
				foreach($this->lines('ls-tree',$commit,'--',...$missing) as $line):
					list($entry,$path) = explode(chr(9),$line,2);
					list(,$type,$blob) = explode(chr(32),$entry);
					if($type === 'blob'):
						$this->blobs[$commit.chr(58).$path] = $blob;
					endif;
				endforeach;
			endif;
		endforeach;
	}
	public function fetch(array $blobs) : void {
		if(trim(strval($this->attempt('config','--get','remote.origin.promisor'))) !== 'true'):
			return;
		endif;
		foreach(array_chunk(array_values(array_unique($blobs)),256) as $chunk):
			$this->run('-c','fetch.negotiationAlgorithm=noop','fetch','--quiet','--no-tags','--no-write-fetch-head','origin',...$chunk);
		endforeach;
	}
	public function blob(string $commit,string $path) : ? string {
		$this->resolve(array($commit),array($path));
		return $this->blobs[$commit.chr(58).$path];
	}
	public function content(string $blob) : string {
		return $this->run('cat-file','blob',$blob);
	}
	public function commits(array $paths,? string $since = null,bool $mainline = false) : array {
		$arguments = array('rev-list','--topo-order','--reverse');
		if($mainline):
			$arguments []= '--first-parent';
		endif;
		$arguments []= is_null($since) ? 'HEAD' : $since.'..HEAD';
		return $this->lines(...$arguments,...array('--',...$paths));
	}
	public function last(string $commit,string $path) : array {
		$line = trim($this->run('log','-1','--format=%H %cI',$commit,'--',$path));
		empty($line) and throw new \RuntimeException('No commit of '.$path.' is reachable from '.$commit);
		return array_combine(array('commit','date'),explode(chr(32),$line));
	}
	public function date(string $commit) : string {
		return trim($this->run('log','-1','--format=%cI',$commit));
	}
}

?>