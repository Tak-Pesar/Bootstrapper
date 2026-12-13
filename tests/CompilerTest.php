<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Compiler\Compiler;

use Tak\Liveproto\Compiler\SyntaxError;

use Tak\Liveproto\Compiler\SemanticError;

use Tak\Liveproto\Tl\Schema;

function workspace(string $name) : string {
	$folder = Suite::folder().DIRECTORY_SEPARATOR.$name;
	Suite::remove($folder);
	mkdir($folder,0777,true);
	copy(current(Suite::sources('edge')),$folder.DIRECTORY_SEPARATOR.'edge.tl');
	return $folder;
}

test('compiler : emits a deterministic artifact',function() : void {
	$contents = Suite::contents();
	$artifact = Compiler::compile($contents);
	same(hash('sha256',$artifact),hash('sha256',Compiler::compile($contents)),'Two compilations of the same sources differ');
	same(hash('sha256',Compiler::compile(Suite::contents('edge'))),hash('sha256',Compiler::compile(Suite::contents('edge'))));
	truthy(strlen($artifact) < 400000,'The artifact is unexpectedly large : '.strlen($artifact).' bytes');
	$classes = Compiler::compile($contents,Schema::CLASSES);
	same(substr($artifact,Schema::HEADER),substr($classes,Schema::HEADER),'The flags must not change the body');
	truthy($artifact !== $classes);
});

test('compiler : writes a versioned and checksummed header',function() : void {
	$contents = Suite::contents('edge');
	$artifact = Compiler::compile($contents,Schema::CLASSES);
	$header = Schema::header($artifact);
	same(Schema::MAGIC,substr($artifact,0,4));
	same(Schema::VERSION,$header['version']);
	same(Schema::CLASSES,$header['flags']);
	same(strlen($artifact),$header['size']);
	same(crc32(substr($artifact,Schema::HEADER)),$header['checksum']);
	same(Compiler::fingerprint($contents,Schema::CLASSES),$header['fingerprint']);
	same(Schema::HEADER,$header['offset1']);
	same(1,$header['sources']);
	truthy($header['offset1'] < $header['offset2'] and $header['offset2'] < $header['offset3'] and $header['offset3'] <= $header['offset4'] and $header['offset4'] < $header['offset5'] and $header['offset5'] < $header['offset6'] and $header['offset6'] < $header['offset7'] and $header['offset7'] < $header['size']);
	same(null,Schema::header(substr($artifact,0,Schema::HEADER - 1)));
	same(null,Schema::header('XXXX'.substr($artifact,4)));
	same(null,Schema::header(substr($artifact,0,-1)));
	same(null,Schema::header(substr_replace($artifact,pack('v',Schema::VERSION + 1),4,2)));
	truthy(is_array(Schema::header(substr($artifact,0,Schema::HEADER),strlen($artifact))));
});

test('compiler : fingerprints sources , names , flags and versions',function() : void {
	$contents = array('a.tl'=>'a#1 = A;','b.tl'=>'b#2 = B;');
	$fingerprint = Compiler::fingerprint($contents);
	same(32,strlen($fingerprint));
	same($fingerprint,Compiler::fingerprint($contents));
	truthy($fingerprint !== Compiler::fingerprint($contents,Schema::CLASSES));
	truthy($fingerprint !== Compiler::fingerprint(array('a.tl'=>'a#1 = A; ','b.tl'=>'b#2 = B;')));
	truthy($fingerprint !== Compiler::fingerprint(array('c.tl'=>'a#1 = A;','b.tl'=>'b#2 = B;')));
	truthy($fingerprint !== Compiler::fingerprint(array('b.tl'=>'b#2 = B;','a.tl'=>'a#1 = A;')));
	truthy($fingerprint !== Compiler::fingerprint(array('a.tl'=>'a#1 = A;b#2 = B;')));
	$plain = Compiler::compile(array('a.tl'=>'a#1 = A;'));
	$noted = Compiler::compile(array('a.tl'=>"// a note\na#1   =   A;"));
	same(Schema::header($plain)['checksum'],Schema::header($noted)['checksum'],'Comments and spaces must not change the body');
	truthy(Schema::header($plain)['fingerprint'] !== Schema::header($noted)['fingerprint']);
});

test('compiler : rebuilds only when something changed',function() : void {
	$folder = workspace('cache');
	$source = $folder.DIRECTORY_SEPARATOR.'edge.tl';
	$output = $folder.DIRECTORY_SEPARATOR.'schema.bin';
	same(true,Compiler::build($output,array($source)));
	$first = file_get_contents($output);
	touch($output,1000000000);
	clearstatcache();
	same(false,Compiler::build($output,array($source)));
	clearstatcache();
	same(1000000000,filemtime($output),'A cached build must not touch the artifact');
	same(true,Compiler::build($output,array($source),force : true));
	same($first,file_get_contents($output));
	same(true,Compiler::build($output,array($source),Schema::CLASSES));
	same(false,Compiler::build($output,array($source),Schema::CLASSES));
	same(true,Compiler::build($output,array($source)));
	file_put_contents($source,file_get_contents($source).chr(10).'extra#999 value:int = Point;'.chr(10));
	same(true,Compiler::build($output,array($source)));
	same(false,Compiler::build($output,array($source)));
	truthy($first !== file_get_contents($output));
	Schema::load($output);
	same('extra',Schema::id(0x999)->name);
	same(array('edge.tl','schema.bin'),array_values(array_diff(scandir($folder),array(chr(46),chr(46).chr(46)))),'Temporary files were left behind');
});

test('compiler : replaces damaged or outdated artifacts',function() : void {
	$folder = workspace('damaged');
	$source = $folder.DIRECTORY_SEPARATOR.'edge.tl';
	$output = $folder.DIRECTORY_SEPARATOR.'schema.bin';
	Compiler::build($output,array($source));
	$valid = file_get_contents($output);
	foreach(array('truncated'=>substr($valid,0,200),'empty'=>strval(null),'foreign'=>str_repeat('x',500),'outdated'=>substr_replace($valid,pack('v',Schema::VERSION + 1),4,2),'refingerprinted'=>substr_replace($valid,str_repeat(chr(0),32),16,32)) as $kind => $damaged):
		file_put_contents($output,$damaged);
		clearstatcache();
		same(true,Compiler::build($output,array($source)),'A '.$kind.' artifact was not rebuilt');
		same($valid,file_get_contents($output),'A '.$kind.' artifact was not replaced');
	endforeach;
});

test('compiler : never leaves a partial artifact behind',function() : void {
	$folder = workspace('atomic');
	$source = $folder.DIRECTORY_SEPARATOR.'edge.tl';
	$output = $folder.DIRECTORY_SEPARATOR.'schema.bin';
	Compiler::build($output,array($source));
	$valid = file_get_contents($output);
	file_put_contents($source,'broken#1 x: = Broken;');
	throws(SyntaxError::class,fn() : bool => Compiler::build($output,array($source)),'in edge.tl on line 1');
	same($valid,file_get_contents($output));
	file_put_contents($source,'broken#1 x:Missing = Broken;');
	throws(SemanticError::class,fn() : bool => Compiler::build($output,array($source)),'Unresolved type `Missing`');
	same($valid,file_get_contents($output));
	throws(\Throwable::class,fn() : bool => Compiler::build($folder.DIRECTORY_SEPARATOR.'missing'.DIRECTORY_SEPARATOR.'schema.bin',array(current(Suite::sources('edge')))));
	same(array('edge.tl','schema.bin'),array_values(array_diff(scandir($folder),array(chr(46),chr(46).chr(46)))),'Temporary files were left behind');
});

test('compiler : refuses to load a damaged artifact',function() : void {
	$folder = workspace('load');
	$output = $folder.DIRECTORY_SEPARATOR.'schema.bin';
	Compiler::build($output,array($folder.DIRECTORY_SEPARATOR.'edge.tl'));
	$valid = file_get_contents($output);
	$flipped = $valid;
	$flipped[strlen($flipped) - 10] = chr(ord($flipped[strlen($flipped) - 10]) ^ 0xff);
	foreach(array(substr($valid,0,-4),$flipped,'LPTL',strval(null)) as $damaged):
		file_put_contents($output,$damaged);
		throws(\RuntimeException::class,fn() => Schema::load($output),'the compiled schema is missing or damaged');
	endforeach;
	throws(\RuntimeException::class,fn() => Schema::load($folder.DIRECTORY_SEPARATOR.'nothing.bin'),'the compiled schema is missing or damaged');
	file_put_contents($output,$valid);
	Schema::load($output);
	same('point',Schema::id(0x2a)->name);
});

?>