<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tools;

final class Miner {
	private array $numbers = array();

	public function __construct(private readonly Git $git,private readonly Origin $origin){
	}
	public function scan(? string $since = null) : array {
		$since = (is_null($since) === false and $this->git->has($since)) ? $since : null;
		$paths = $this->origin->paths();
		$commits = array_map(fn(bool $mainline) : array => $this->git->commits($paths,$since,$mainline),array(false,true));
		$this->prepare(array_values(array_unique(array_merge(...$commits))));
		$found = array();
		foreach($commits as $mainline => $list):
			foreach($list as $commit):
				$state = $this->state($commit);
				if(is_null($state) === false):
					$found[$state['layer']] = $state + array('mainline'=>boolval($mainline));
				endif;
			endforeach;
		endforeach;
		ksort($found);
		return $found;
	}
	public function current() : ? int {
		$state = $this->state($this->git->head());
		return is_null($state) ? null : $state['layer'];
	}
	public function describe(array $state) : array {
		$files = array();
		$contents = array();
		foreach($state['files'] as $name => $file):
			$content = $this->git->content($file['blob']);
			$last = $this->git->last($state['commit'],$file['path']);
			$files []= array(
				'name'=>$name,
				'path'=>$file['path'],
				'commit'=>$last['commit'],
				'date'=>$last['date'],
				'url'=>$this->origin->raw($last['commit'],$file['path']),
				'blob'=>$file['blob'],
				'sha256'=>hash('sha256',$content),
				'size'=>strlen($content)
			);
			$contents[$name] = $content;
		endforeach;
		$last = $this->git->last($state['commit'],$state['evidence']['path']);
		$metadata = array(
			'layer'=>$state['layer'],
			'repository'=>$this->origin->repository,
			'branch'=>$this->origin->branch,
			'commit'=>$files[0]['commit'],
			'date'=>$files[0]['date'],
			'evidence'=>array(
				'path'=>$state['evidence']['path'],
				'commit'=>$last['commit'],
				'url'=>$this->origin->raw($last['commit'],$state['evidence']['path']),
				'match'=>$state['evidence']['match']
			),
			'files'=>$files
		);
		return array($metadata,$contents);
	}
	private function prepare(array $commits) : void {
		$this->git->resolve($commits,$this->origin->paths());
		$blobs = array();
		foreach($commits as $commit):
			$files = $this->files($commit);
			foreach(empty($files) ? array() : $this->origin->rules as list($path)):
				$blobs []= is_null($path) ? current($files)['blob'] : $this->git->blob($commit,$path);
			endforeach;
		endforeach;
		$this->git->fetch(array_filter($blobs));
	}
	private function files(string $commit) : array {
		$files = array();
		foreach($this->origin->sets as $set):
			if(is_null($this->git->blob($commit,current($set))) === false):
				foreach($set as $name => $path):
					$blob = $this->git->blob($commit,$path);
					if(is_null($blob) === false):
						$files[$name] = array('path'=>$path,'blob'=>$blob);
					endif;
				endforeach;
				break;
			endif;
		endforeach;
		return $files;
	}
	private function state(string $commit) : ? array {
		$files = $this->files($commit);
		if(empty($files)):
			return null;
		endif;
		foreach($this->origin->rules as list($path,$pattern)):
			$blob = is_null($path) ? current($files)['blob'] : $this->git->blob($commit,$path);
			$evidence = is_null($blob) ? null : $this->detect($path ?? current($files)['path'],$blob,$pattern);
			if(is_null($evidence) === false):
				return array('layer'=>$evidence['layer'],'commit'=>$commit,'files'=>$files,'evidence'=>$evidence);
			endif;
		endforeach;
		return null;
	}
	private function detect(string $path,string $blob,string $pattern) : ? array {
		$key = $blob.chr(32).$pattern;
		if(array_key_exists($key,$this->numbers) === false):
			$this->numbers[$key] = null;
			if(preg_match_all($pattern,$this->git->content($blob),$matches) > 0):
				$layers = array_map(intval(...),$matches[1]);
				$this->numbers[$key] = array('layer'=>max($layers),'path'=>$path,'match'=>trim($matches[0][array_search(max($layers),$layers,true)]));
			endif;
		endif;
		return $this->numbers[$key];
	}
}

?>