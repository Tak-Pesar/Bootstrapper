<?php

declare(strict_types = 1);

namespace Tak\Liveproto;

use Tak\Liveproto\Compiler\Compiler;

use Tak\Liveproto\Tl\Generator;

use Tak\Liveproto\Tl\Schema;

use Tak\Asyncio\Loop;

use function Tak\Asyncio\File\read;

use function Tak\Asyncio\File\write;

use function Tak\Asyncio\File\isDirectory;

use function Tak\Asyncio\File\deleteDirectory;

function setup(string $path) : void {
	Loop::queue(function() use($path) : void {
		$root = realpath($path);
		$src = $root.DIRECTORY_SEPARATOR.'src';
		$tlpath = $src.DIRECTORY_SEPARATOR.'Tl';
		putenv('TLPATH='.$tlpath);
		$_ENV['TLPATH'] = $tlpath;
		$package = json_decode(read($root.DIRECTORY_SEPARATOR.'composer.json'),true);
		$native = boolval(($package['extra']['tl'] ?? null) === 'schema');
		$classes = boolval($native === false or strtolower(strval(getenv('TLMODE') ?: ($_ENV['TLMODE'] ?? null))) === 'classes');
		$folders = array($tlpath.DIRECTORY_SEPARATOR.'Types',$tlpath.DIRECTORY_SEPARATOR.'Functions');
		$compiled = Compiler::build(flags : $classes ? Schema::CLASSES : 0);
		if($classes):
			if($compiled or $native === false or count(array_filter($folders,isDirectory(...))) < count($folders)):
				Generator::$registry = boolval($native === false);
				Generator::start();
			endif;
		else:
			array_map(deleteDirectory(...),array_filter($folders,isDirectory(...)));
		endif;
		$errorsfile = strval($src.DIRECTORY_SEPARATOR.'Errors'.DIRECTORY_SEPARATOR.'errors.json');
		try {
			if($contents = @file_get_contents('http://core.telegram.org/file/400780400470/3/OY6JMkb69K4.143326.json/3c10f72ff9ce45e8a9')){
				$errorscontent = json_decode($contents,flags : JSON_THROW_ON_ERROR);
				write($errorsfile,json_encode($errorscontent->descriptions,flags : JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT));
			}
		} catch(\Throwable){
		}
	});
	Loop::run();
}

?>