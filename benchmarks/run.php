<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Benchmarks;

use Tak\Liveproto\Compiler\Compiler;

use Tak\Liveproto\Compiler\Lexer;

use Tak\Liveproto\Compiler\Parser;

use Tak\Liveproto\Compiler\Analyzer;

use Tak\Liveproto\Compiler\Emitter;

use Tak\Liveproto\Compiler\TokenType;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\Decoder;

use Tak\Liveproto\Tests\Suite;

ini_set('memory_limit','-1');

$autoload = array_filter(array(getenv('TLAUTOLOAD') ?: null,dirname(__DIR__).'/tests/vendor/autoload.php',dirname(__DIR__).'/vendor/autoload.php',dirname(__DIR__,3).'/autoload.php'),fn(? string $path) : bool => is_null($path) === false and is_file($path));

if(empty($autoload)):
	fwrite(STDERR,'The composer autoloader was not found , install the dependencies or set TLAUTOLOAD'.PHP_EOL);
	exit(2);
endif;

require current($autoload);

require dirname(__DIR__).DIRECTORY_SEPARATOR.'tests'.DIRECTORY_SEPARATOR.'Support.php';

function measure(callable $callback,int $rounds = 5) : array {
	$best = PHP_INT_MAX;
	$result = null;
	for($i = 0;$i < $rounds;$i++):
		$time = hrtime(true);
		$result = $callback();
		$best = min($best,hrtime(true) - $time);
	endfor;
	return array($best / 1e6,$result);
}

function rate(callable $callback,float $seconds = 0.4) : float {
	$count = 0;
	$batch = 1;
	$started = hrtime(true);
	do {
		for($i = 0;$i < $batch;$i++):
			$callback();
		endfor;
		$count += $batch;
		$elapsed = (hrtime(true) - $started) / 1e9;
		$batch = max(1,min($batch << 1,1 << 14));
	} while($elapsed < $seconds);
	return $count / $elapsed;
}

function section(string $title) : void {
	echo PHP_EOL,$title,PHP_EOL,str_repeat(chr(45),strlen($title)),PHP_EOL;
}

function line(string $label,string ...$values) : void {
	echo str_pad($label,44),implode(array_map(fn(string $value) : string => str_pad($value,16,chr(32),STR_PAD_LEFT),$values)),PHP_EOL;
}

function size(int | float $bytes) : string {
	return $bytes >= 1048576 ? number_format($bytes / 1048576,2).' MB' : number_format($bytes / 1024,1).' KB';
}

function cases(callable $make,callable $method) : array {
	$peer = fn(int $id) : object => $make('peerUser',array('user_id'=>$id));
	$message = fn(int $i) : object => $make('message',array('id'=>$i,'from_id'=>$peer(1000 + $i),'peer_id'=>$peer(777),'date'=>1700000000 + $i,'message'=>str_repeat('Hello LiveProto ',4).$i,'out'=>boolval($i % 2 === 0),'entities'=>array($make('messageEntityBold',array('offset'=>0,'length'=>5)),$make('messageEntityUrl',array('offset'=>6,'length'=>9)),$make('messageEntityMentionName',array('offset'=>1,'length'=>2,'user_id'=>5))),'views'=>$i,'forwards'=>$i,'edit_date'=>$i,'grouped_id'=>$i * 7));
	$user = fn(int $i) : object => $make('user',array('id'=>$i,'access_hash'=>$i * 31,'first_name'=>'First'.$i,'last_name'=>'Last'.$i,'username'=>'user'.$i,'phone'=>'1555000'.$i,'bot'=>false,'verified'=>true,'status'=>$make('userStatusOnline',array('expires'=>1700000000))));
	return array(
		'messages.sendMessage'=>$method('messages.sendMessage',array('peer'=>$make('inputPeerUser',array('user_id'=>777000,'access_hash'=>-123456789)),'message'=>str_repeat('Hello LiveProto ',4),'random_id'=>42,'silent'=>true,'entities'=>array($make('messageEntityBold',array('offset'=>0,'length'=>5))))),
		'message'=>$message(7),
		'updates ( 50 messages , 50 users )'=>$make('updates',array('updates'=>array_map(fn(int $i) : object => $make('updateNewMessage',array('message'=>$message($i),'pts'=>$i,'pts_count'=>1)),range(1,50)),'users'=>array_map($user,range(1,50)),'chats'=>array(),'date'=>1700000000,'seq'=>1)),
		'msgsAck ( 100 ids )'=>$make('msgsAck',array('msg_ids'=>range(1,100)))
	);
}

$contents = Suite::contents();

section('Environment');

line('php',PHP_VERSION);

line('opcache',(function_exists('opcache_get_status') and ini_get('opcache.enable_cli')) ? 'on' : 'off');

section('Compilation');

line('stage','time');

$tokens = 0;

list($lexing) = measure(function() use($contents,& $tokens) : void {
	$tokens = 0;
	foreach($contents as $source => $content):
		$lexer = new Lexer($content,$source);
		do {
			$tokens++;
		} while($lexer->next()->type !== TokenType::END);
	endforeach;
});

line('lexing ( '.number_format($tokens).' tokens )',number_format($lexing,1).' ms');

foreach($contents as $source => $content):
	list($time,$document) = measure(fn() : object => Parser::fromString($content,$source));
	line('parsing '.$source.' ( '.count($document->declarations).' )',number_format($time,1).' ms');
endforeach;

list($parsing,$documents) = measure(fn() : array => Compiler::parse($contents));

list($analysis,$program) = measure(fn() : object => Analyzer::check(...$documents));

list($emission,$artifact) = measure(fn() : string => Emitter::emit($program,Compiler::fingerprint($contents)));

line('parsing all sources',number_format($parsing,1).' ms');

line('semantic analysis ( '.count($program->combinators).' )',number_format($analysis,1).' ms');

line('emitting the artifact',number_format($emission,1).' ms');

$output = Suite::folder().DIRECTORY_SEPARATOR.'benchmark.bin';

list($build) = measure(function() use($output) : bool {
	@unlink($output);
	return Compiler::build($output);
});

list($cached) = measure(fn() : bool => Compiler::build($output),20);

line('full build to disk',number_format($build,1).' ms');

line('cached build',number_format($cached,2).' ms');

section('Footprint');

line('output','size','on disk');

line('compiled schema',size(strlen($artifact)),size(intval(ceil(strlen($artifact) / 4096)) * 4096));

line('compiled schema ( gzip )',size(strlen(gzencode($artifact,9))),strval(null));

$header = Schema::header($artifact);

line('  strings , fields and records',size($header['offset1'] - Schema::HEADER),strval(null));

foreach(array('sources'=>1,'constructor ids'=>2,'method names'=>3,'constructor names'=>4) as $name => $index):
	line('  '.$name,size(($index === 4 ? $header['size'] : $header['offset'.($index + 1)]) - $header['offset'.$index]),strval(null));
endforeach;

section('Startup');

line('step','time','memory');

$before = memory_get_usage();

list($loading) = measure(fn() => Schema::load($output),20);

line('loading the schema',number_format($loading * 1000,0).' us',size(memory_get_usage() - $before));

$before = memory_get_usage();

$time = hrtime(true);

$descriptors = iterator_to_array(Schema::all(),false);

line('resolving every descriptor',number_format((hrtime(true) - $time) / 1e6,1).' ms',size(memory_get_usage() - $before));

$ids = array_map(fn(object $tl) : int => $tl->id,$descriptors);

$names = array_map(fn(object $tl) : string => $tl->name,array_filter($descriptors,fn(object $tl) : bool => $tl->function));

line('  for each descriptor',strval(null),number_format((memory_get_usage() - $before) / count($descriptors)).' bytes');

$descriptors = null;

$hot = array_slice($ids,0,300);

Schema::sweep();

array_map(Schema::id(...),$hot);

$time = hrtime(true);

Schema::sweep();

line('sweeping with 300 types in use',number_format((hrtime(true) - $time) / 1e6,2).' ms',size(memory_get_usage() - $before));

$time = hrtime(true);

array_map(Schema::id(...),$hot);

line('using those 300 types again',number_format((hrtime(true) - $time) / 1e6,2).' ms',size(memory_get_usage() - $before));

Schema::load($output);

$index = 0;

line('cold lookups by id',number_format(rate(function() use($ids,& $index,$output) : void {
	if($index % count($ids) === 0):
		Schema::load($output);
	endif;
	Schema::id($ids[$index++ % count($ids)]);
})).' /s',strval(null));

line('warm lookups by id',number_format(rate(function() use($ids,& $index) : void {
	Schema::id($ids[$index++ % count($ids)]);
})).' /s',strval(null));

line('warm lookups by method name',number_format(rate(function() use($names,& $index) : void {
	Schema::method($names[$index++ % count($names)]);
})).' /s',strval(null));

section('Throughput');

line('case','bytes','rate','volume');

Suite::schema();

foreach(cases(fn(string $name,array $fields) : object => Schema::create($name,$fields),fn(string $name,array $fields) : object => Schema::method($name)->create($fields)) as $name => $object):
	$data = $object->read();
	$rate = rate(fn() : string => $object->read());
	line('encode '.$name,number_format(strlen($data)),number_format($rate).' /s',number_format($rate * strlen($data) / 1048576,1).' MB/s');
	if($object->getDescriptor()->function === false):
		$rate = rate(function() use($data) : object {
			$offset = 0;
			return Decoder::object($data,$offset);
		});
		line('decode '.$name,number_format(strlen($data)),number_format($rate).' /s',number_format($rate * strlen($data) / 1048576,1).' MB/s');
	endif;
endforeach;

section('Memory');

line('peak usage of this run',size(memory_get_peak_usage()));

echo PHP_EOL;

?>