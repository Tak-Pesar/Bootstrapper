<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Compiler\Compiler;

use Tak\Liveproto\Compiler\SyntaxError;

use Tak\Liveproto\Compiler\SemanticError;

use Tak\Liveproto\Tl\Schema;

function cli(string ...$arguments) : array {
	function_exists('proc_open') || skip('proc_open is not available');
	$ini = php_ini_loaded_file();
	$command = array_merge(array(PHP_BINARY),is_string($ini) ? array('-c',$ini) : array(),array(dirname(__DIR__).DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.'tl.php'),$arguments);
	$process = proc_open($command,array(1=>array('pipe','w'),2=>array('pipe','w')),$pipes);
	$output = array_map(stream_get_contents(...),$pipes);
	array_map(fclose(...),$pipes);
	return array(proc_close($process),str_replace(chr(13),strval(null),$output[1]),str_replace(chr(13),strval(null),$output[2]));
}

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
	same('dc326b9deb02edc4031e43fca0b5463310bc584b49801f5840d5e7958f647f87',hash('sha256',substr(Compiler::compile(Suite::contents('edge')),Schema::HEADER)),'The bytes compiled for the fixture changed');
	same(substr($artifact,Schema::HEADER),substr(Compiler::compile(array_map(fn(string $content) : string => str_replace(chr(10),chr(13).chr(10),$content),$contents)),Schema::HEADER),'Line endings must not change the body');
	truthy(strlen($artifact) < 400000,'The artifact is unexpectedly large : '.strlen($artifact).' bytes');
});

test('compiler : writes a versioned and checksummed header',function() : void {
	$contents = Suite::contents('edge');
	$artifact = Compiler::compile($contents);
	$header = Schema::header($artifact);
	same(Schema::MAGIC,substr($artifact,0,4));
	same(Schema::VERSION,$header['version']);
	same(strlen($artifact),$header['size']);
	same(crc32(substr($artifact,Schema::HEADER)),$header['checksum']);
	same(Compiler::fingerprint($contents),$header['fingerprint']);
	same(80,Schema::HEADER);
	same(array(1,23,5,17),array($header['sources'],$header['ids'],$header['methods'],$header['constructors']));
	same(array($header['offset1'] + 8,$header['offset2'] + 23 * 8,$header['offset3'] + 5 * 8,$header['offset4'] + 17 * 8),array($header['offset2'],$header['offset3'],$header['offset4'],$header['size']));
	truthy(Schema::HEADER < $header['offset1']);
	same(null,Schema::header(substr($artifact,0,Schema::HEADER - 1)));
	same(null,Schema::header('XXXX'.substr($artifact,4)));
	same(null,Schema::header(substr($artifact,0,-1)));
	same(null,Schema::header(substr_replace($artifact,pack('V',Schema::VERSION + 1),4,4)));
	truthy(is_array(Schema::header(substr($artifact,0,Schema::HEADER),strlen($artifact))));
	foreach(array(48=>$header['sources'] + 1,52=>$header['ids'] - 1,56=>0,60=>$header['constructors'] + 2,64=>$header['offset1'] + 8,68=>$header['offset2'] - 8,72=>$header['offset4'],76=>$header['size']) as $position => $value):
		same(null,Schema::header(substr_replace($artifact,pack('V',$value),$position,4)),'A header with a wrong value at '.$position.' was accepted');
	endforeach;
	same($header,Schema::verify($artifact));
	same(null,Schema::verify(substr_replace($artifact,chr(ord($artifact[Schema::HEADER + 5]) ^ 1),Schema::HEADER + 5,1)));
	same(null,Schema::verify(substr_replace($artifact,pack('V',$header['checksum'] ^ 1),8,4)));
	same(null,Schema::verify(substr($artifact,0,Schema::HEADER)));
	same(null,Schema::verify(strval(null)));
	same(array(21,10),array(Schema::RECORD,Schema::FIELD));
});

test('compiler : fingerprints sources , names and versions',function() : void {
	$contents = array('a.tl'=>'a#1 = A;','b.tl'=>'b#2 = B;');
	$fingerprint = Compiler::fingerprint($contents);
	same(32,strlen($fingerprint));
	same($fingerprint,Compiler::fingerprint($contents));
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
	unlink($output);
	same(true,Compiler::build($output,array($source)));
	same($first,file_get_contents($output));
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
	$flipped = substr_replace($valid,chr(ord($valid[strlen($valid) - 10]) ^ 0xff),strlen($valid) - 10,1);
	$shifted = substr_replace($valid,pack('V',unpack('V',$valid,52)[true] + 1),52,4);
	foreach(array('truncated'=>substr($valid,0,200),'empty'=>strval(null),'foreign'=>str_repeat('x',500),'outdated'=>substr_replace($valid,pack('v',Schema::VERSION + 1),4,2),'refingerprinted'=>substr_replace($valid,str_repeat(chr(0),32),16,32),'flipped'=>$flipped,'shifted'=>$shifted) as $kind => $damaged):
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
	throws(\RuntimeException::class,fn() : bool => Compiler::build($output,array($folder.DIRECTORY_SEPARATOR.'nothing.tl')),'Could not read the schema source');
	throws(\InvalidArgumentException::class,fn() : bool => Compiler::build($output,array($source,current(Suite::sources('edge')))),'The schema source edge.tl is given more than once');
	throws(\OverflowException::class,fn() : string => Compiler::compile(array('deep.tl'=>"a#1 = A;\n---functions---\nf#2 = ".str_repeat('Vector<',255).'A'.str_repeat(chr(62),255).chr(59))),'The result of f is nested too deeply');
	truthy(is_array(Schema::verify(Compiler::compile(array('deep.tl'=>"a#1 = A;\n---functions---\nf#2 = ".str_repeat('Vector<',254).'A'.str_repeat(chr(62),254).chr(59))))));
	same($valid,file_get_contents($output));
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

test('compiler : the default schema heals itself',function() : void {
	$output = Schema::path();
	is_writable(dirname($output)) || skip('The folder of the schema is not writable');
	$previous = is_file($output) ? file_get_contents($output) : null;
	try {
		is_null($previous) || unlink($output);
		Schema::load();
		$valid = file_get_contents($output);
		same(Compiler::fingerprint(Suite::contents()),Schema::verify($valid)['fingerprint']);
		same(false,Compiler::build());
		file_put_contents($output,substr_replace($valid,chr(ord($valid[strlen($valid) - 10]) ^ 0xff),strlen($valid) - 10,1));
		Schema::load();
		same($valid,file_get_contents($output),'A damaged schema was not compiled again');
		same('inputPeerUser',Schema::id(0xdde8a54c)->name);
		file_put_contents($output,substr_replace($valid,chr(ord($valid[strlen($valid) - 10]) ^ 0xff),strlen($valid) - 10,1));
		same(true,Compiler::build());
		same($valid,file_get_contents($output));
		file_put_contents($output,substr($valid,0,100));
		Schema::load();
		same($valid,file_get_contents($output));
	} finally {
		is_null($previous) ? @unlink($output) : file_put_contents($output,$previous);
	}
});

test('compiler : the command line checks , builds and formats',function() : void {
	$folder = workspace('cli');
	$source = $folder.DIRECTORY_SEPARATOR.'edge.tl';
	$output = $folder.DIRECTORY_SEPARATOR.'schema.bin';
	same(array(0,'edge.tl : layer 7 , 18 constructors , 5 functions'.PHP_EOL.'The schema is valid , '.strlen(Compiler::compile(Suite::contents('edge'))).' bytes'.PHP_EOL,strval(null)),cli('check',$source));
	list($status,$stdout) = cli('check');
	same(0,$status);
	truthy(str_contains($stdout,'api.tl : layer '.intval(Suite::program()->sources[0][true]).' , ') and str_contains($stdout,'The schema is valid , '.strlen(Compiler::compile(Suite::contents())).' bytes'));
	same(array(0,'The schema was compiled to '.$output.PHP_EOL,strval(null)),cli('build','--output='.$output,$source));
	same(array(0,'The schema is up to date in '.$output.PHP_EOL,strval(null)),cli('build',$source,'--output='.$output));
	same(Compiler::compile(Suite::contents('edge')),file_get_contents($output));
	list($status,$stdout) = cli('format',$source);
	same(0,$status);
	same(array_map(fn(object $declaration) : string => $declaration->format(),Compiler::parse(Suite::contents('edge'))[0]->declarations),explode(PHP_EOL,rtrim($stdout)));
	file_put_contents($source,"a#1 x:Missing = A;\nb#1 = B;");
	same(array(1,strval(null),'Duplicate constructor id `#1` for `b` , already used by `a` on line 1 in edge.tl on line 2 , column 1'.PHP_EOL.'Unresolved type `Missing` in `a` in edge.tl on line 1 , column 7'.PHP_EOL.'2 problems'.PHP_EOL),cli('check',$source));
	file_put_contents($source,'a#1 x: = A;');
	same(array(1,strval(null),'Unexpected `=` , expected a type in edge.tl on line 1 , column 8'.PHP_EOL.'a#1 x: = A;'.PHP_EOL.str_repeat(chr(32),7).chr(94).PHP_EOL),cli('check',$source));
	same(array(1,strval(null),'Unexpected `=` , expected a type in edge.tl on line 1 , column 8'.PHP_EOL.'a#1 x: = A;'.PHP_EOL.str_repeat(chr(32),7).chr(94).PHP_EOL),cli('build','--output='.$output,$source));
	same(Compiler::compile(Suite::contents('edge')),file_get_contents($output));
	file_put_contents($source,"a#1 = A;\n---functions---\nf#2 x:!X = X;");
	same(array(0,'edge.tl : layer 0 , 1 constructors , 1 functions'.PHP_EOL.'notice : Type variable `X` of `f` is not declared , `{X:Type}` is assumed in edge.tl on line 3 , column 7'.PHP_EOL.'The schema is valid , '.strlen(Compiler::compile(array('edge.tl'=>file_get_contents($source)))).' bytes'.PHP_EOL,strval(null)),cli('check',$source));
	same(array(1,2,2,2),array(cli('check',$folder.DIRECTORY_SEPARATOR.'nothing.tl')[0],cli()[0],cli('nothing')[0],cli('check','--nothing')[0]));
});

?>