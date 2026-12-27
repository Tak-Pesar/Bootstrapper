<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tools;

use Tak\Liveproto\Compiler\Compiler;

use Tak\Liveproto\Compiler\Parser;

final class Release {
	public const string TARGET = 'src/Tl/api.tl';
	private const string PATTERN = '~^([vV]?)(\d+)\.(\d+)\.(\d+)$~';

	public readonly string $root;
	public readonly Origin $origin;

	public function __construct(private readonly Archive $archive,? string $root = null){
		$this->root = rtrim($root ?? dirname(__DIR__),DIRECTORY_SEPARATOR);
		$this->origin = current(array_filter(Origin::all(),fn(Origin $origin) : bool => $origin->primary));
	}
	static public function header() : string {
		return '---types---'.str_repeat(chr(10),2);
	}
	static public function prepare(string $content) : string {
		return preg_match('~^\s*---types---~',$content) === 1 ? $content : self::header().$content;
	}
	static public function body(string $content,int $layer) : string {
		$position = strrpos($content,trim(self::header()));
		$position === false and throw new \RuntimeException('Layer '.$layer.' has no types section');
		return trim(substr($content,$position + strlen(trim(self::header())))).str_repeat(chr(10),2).'// LAYER '.$layer.chr(10);
	}
	static public function versions(array $tags) : array {
		$versions = array();
		foreach($tags as $tag):
			if(preg_match(self::PATTERN,$tag,$match) === 1):
				$versions[$tag] = array_map(intval(...),array_slice($match,2));
			endif;
		endforeach;
		uasort($versions,fn(array $first,array $second) : int => $first <=> $second);
		return $versions;
	}
	static public function next(string $tag) : string {
		preg_match(self::PATTERN,$tag,$match) === 1 || throw new \InvalidArgumentException('The tag '.$tag.' is not a semantic version');
		return $match[1].$match[2].chr(46).$match[3].chr(46).strval(intval($match[4]) + 1);
	}
	public function target() : string {
		return $this->root.DIRECTORY_SEPARATOR.str_replace(chr(47),DIRECTORY_SEPARATOR,self::TARGET);
	}
	public function layer() : ? int {
		return Parser::fromString(strval(file_get_contents($this->target())),'api.tl')->layer;
	}
	public function content(Snapshot $snapshot,string $current) : string {
		if($snapshot->repository === $this->origin->repository):
			return self::prepare($snapshot->main());
		endif;
		$body = self::body($snapshot->main(),$snapshot->layer);
		$position = strpos($current,chr(10).strtok($body,chr(10)).chr(10));
		$position === false and throw new \RuntimeException($snapshot->label().' of '.$snapshot->repository.' does not continue the core types of the installed schema');
		return substr($current,0,$position + 1).$body;
	}
	public function apply() : array {
		$snapshot = $this->archive->latest() ?? throw new \RuntimeException('The archive has no layer');
		$snapshot->format() === 'tl' || throw new \RuntimeException($snapshot->label().' is only archived as '.$snapshot->format().' and can not be installed');
		$current = is_file($this->target()) ? strval(file_get_contents($this->target())) : strval(null);
		$content = $this->content($snapshot,$current);
		$before = strlen($current) > 0 ? Parser::fromString($current,'api.tl')->layer : null;
		if($content === $current):
			return array('changed'=>false,'layer'=>$snapshot->layer,'from'=>$before,'snapshot'=>$snapshot);
		endif;
		$document = Parser::fromString($content,'api.tl');
		if($document->layer !== $snapshot->layer):
			throw new \RuntimeException($snapshot->path.' declares layer '.var_export($document->layer,true).' , layer '.$snapshot->layer.' was expected');
		endif;
		if(is_null($before) === false and $snapshot->layer < $before):
			throw new \RuntimeException('Layer '.$snapshot->layer.' is older than the installed layer '.$before);
		endif;
		$old = Changelog::declarations(array('api.tl'=>$current));
		$changes = Changelog::compare($old,Changelog::declarations(array('api.tl'=>$content)));
		$removed = count($changes['constructors']['removed']) + count($changes['methods']['removed']);
		if($removed * 4 > count($old['constructors']) + count($old['methods'])):
			throw new \RuntimeException('Layer '.$snapshot->layer.' removes '.$removed.' declarations , more than a quarter of the installed schema');
		endif;
		$contents = array();
		foreach(Compiler::sources() as $source):
			$contents[basename($source)] = basename($source) === basename(self::TARGET) ? $content : strval(file_get_contents($source));
		endforeach;
		array_key_exists(basename(self::TARGET),$contents) || throw new \RuntimeException('The compiler does not read '.self::TARGET);
		Compiler::compile($contents);
		Archive::put($this->target(),$content);
		return array('changed'=>true,'layer'=>$snapshot->layer,'from'=>$before,'snapshot'=>$snapshot);
	}
	public function plan(Git $git) : array {
		$versions = self::versions($git->lines('tag','--list'));
		empty($versions) and throw new \RuntimeException('No version tag like v1.2.3 was found , the next version can not be derived');
		$tags = array_keys($versions);
		$current = end($tags);
		$anchor = trim($git->run('log','-1','--format=%H','--',self::TARGET));
		$pending = empty(array_intersect($git->lines('tag','--contains',$anchor),$tags));
		return array(
			'pending'=>$pending,
			'version'=>$pending ? self::next($current) : $current,
			'previous'=>$pending ? $current : ($tags[count($tags) - 2] ?? null),
			'layer'=>$this->layer()
		);
	}
	public function notes(string $before,string $after) : string {
		$from = Parser::fromString($before,'api.tl')->layer;
		$to = Parser::fromString($after,'api.tl')->layer;
		$found = $this->find($after);
		$steps = array();
		$state = Changelog::declarations(array('api.tl'=>$before));
		$previous = array('layer'=>$from,'source'=>array('repository'=>$this->origin->repository));
		$chain = array();
		foreach($this->archive->layers() as $layer => $snapshot):
			if($snapshot->repository === $this->origin->repository and $layer > intval($from) and $layer < intval($to) and current($snapshot->names()) === 'api.tl'):
				$chain []= array($snapshot,$snapshot->main());
			endif;
		endforeach;
		$chain []= array($found,$after);
		foreach($chain as list($snapshot,$content)):
			$next = Changelog::declarations(array('api.tl'=>$content));
			$main = $snapshot?->metadata['files'][0];
			$entry = array(
				'layer'=>$snapshot?->layer ?? $to,
				'previous'=>$previous['layer'],
				'revision'=>$snapshot?->revision ?? 1,
				'date'=>is_null($snapshot) ? gmdate('Y-m-d') : substr($snapshot->metadata['date'],0,10),
				'source'=>array('repository'=>$snapshot?->repository ?? $this->origin->repository,'commit'=>$main['commit'] ?? strval(null),'url'=>$main['url'] ?? strval(null)),
				'changes'=>Changelog::compare($state,$next)
			);
			$steps []= array('title'=>$snapshot?->label() ?? 'Layer '.$to,'entry'=>$entry,'previous'=>$previous);
			$previous = $entry;
			$state = $next;
		endforeach;
		return Changelog::notes($steps,basename($this->archive->root).'/CHANGELOG.md');
	}
	private function find(string $content) : ? Snapshot {
		$hash = hash('sha256',str_starts_with($content,self::header()) ? substr($content,strlen(self::header())) : $content);
		return array_find(array_reverse($this->archive->snapshots()),fn(Snapshot $snapshot) : bool => $snapshot->repository === $this->origin->repository ? $snapshot->metadata['files'][0]['sha256'] === $hash : (str_contains($snapshot->main(),trim(self::header())) and str_ends_with($content,chr(10).self::body($snapshot->main(),$snapshot->layer))));
	}
}

?>