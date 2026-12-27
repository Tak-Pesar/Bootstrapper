<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tl;

use Tak\Liveproto\Compiler\Compiler;

use Tak\Liveproto\Compiler\Parser;

use Tak\Liveproto\Docs\Catalog;

use Tak\Liveproto\Docs\Descriptions;

use Tak\Liveproto\Docs\History;

use Tak\Liveproto\Docs\Output;

use Tak\Liveproto\Docs\Remote;

use Tak\Liveproto\Docs\Site;

abstract class DocBuilder {
	static public function root() : string {
		return dirname(__DIR__,2);
	}
	static public function path() : string {
		return strval(getenv('DOCPATH') ?: ($_ENV['DOCPATH'] ?? (defined('DOCPATH') ? DOCPATH : self::root().DIRECTORY_SEPARATOR.'docs')));
	}
	static public function resources() : string {
		return self::root().DIRECTORY_SEPARATOR.'docs'.DIRECTORY_SEPARATOR.'site';
	}
	static public function changelog() : string {
		return self::root().DIRECTORY_SEPARATOR.'schemas'.DIRECTORY_SEPARATOR.'changelog.json';
	}
	static public function layer(bool $secret = false) : int {
		$source = __DIR__.DIRECTORY_SEPARATOR.($secret ? 'secret.tl' : 'api.tl');
		$content = @file_get_contents($source);
		$layer = Parser::fromString(is_string($content) ? $content : throw new \RuntimeException('Could not read the schema source '.$source),basename($source))->layer;
		return is_null($layer) ? throw new \Exception('The desired layer was not found !') : $layer;
	}
	static public function catalog(array $sources = array()) : Catalog {
		$contents = array();
		foreach(empty($sources) ? Compiler::sources() : $sources as $source):
			$content = @file_get_contents($source);
			$contents[basename($source)] = is_string($content) ? $content : throw new \RuntimeException('Could not read the schema source '.$source);
		endforeach;
		return Catalog::fromContents($contents);
	}
	static public function describe(bool $all = false,int $limit = 0,? callable $report = null,? callable $fetch = null,array $sources = array(),? string $resources = null) : array {
		$path = ($resources ?? self::resources()).DIRECTORY_SEPARATOR.'data'.DIRECTORY_SEPARATOR.'descriptions.json';
		$descriptions = Descriptions::load($path);
		$counts = new Remote(Site::settings($resources ?? self::resources())['telegram'],$fetch)->refresh(self::catalog($sources),$descriptions,$all,$limit,$report);
		$content = $descriptions->encode();
		$counts['written'] = (is_file($path) and file_get_contents($path) === $content) === false;
		if($counts['written']):
			is_dir(dirname($path)) || mkdir(dirname($path),0777,true);
			$temporary = $path.'.tmp';
			if(file_put_contents($temporary,$content) !== strlen($content) or rename($temporary,$path) === false):
				throw new \RuntimeException('Could not write the descriptions file '.$path);
			endif;
		endif;
		return $counts;
	}
	static public function start(? string $output = null,string $base = '/',bool $dry = false,array $sources = array(),? string $changelog = null,? string $resources = null) : array {
		$resources ??= self::resources();
		if(is_dir($resources) === false):
			throw new \RuntimeException('The documentation resources were not found in '.$resources.' , build the documentation from a checkout of the repository');
		endif;
		$catalog = self::catalog($sources);
		$descriptions = Descriptions::load($resources.DIRECTORY_SEPARATOR.'data'.DIRECTORY_SEPARATOR.'descriptions.json');
		$history = History::load($changelog ?? self::changelog());
		return new Site($catalog,$descriptions,$history,$resources,$base)->build(new Output($output ?? self::path(),$dry));
	}
}

?>