<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Benchmarks;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\Decoder;

use Tak\Liveproto\Tests\Suite;

use Tak\Liveproto\Tests\Legacy;

ini_set('memory_limit','-1');

$mode = strtolower(strval($argv[1] ?? null));

if($mode === 'compare'):
	compare(json_decode(file_get_contents($argv[2]),true),json_decode(file_get_contents($argv[3]),true));
	exit(0);
elseif(in_array($mode,array('schema','classes'),true) === false):
	fwrite(STDERR,'Usage : php benchmarks/scale.php classes > classes.json , php benchmarks/scale.php schema > schema.json , php benchmarks/scale.php compare classes.json schema.json'.PHP_EOL);
	exit(2);
endif;

$autoload = array_filter(array(getenv('TLAUTOLOAD') ?: null,dirname(__DIR__).'/vendor/autoload.php',dirname(__DIR__,3).'/autoload.php'),fn(? string $path) : bool => is_null($path) === false and is_file($path));

if(empty($autoload)):
	fwrite(STDERR,'The composer autoloader was not found , install the dependencies or set TLAUTOLOAD'.PHP_EOL);
	exit(2);
endif;

require current($autoload);

require dirname(__DIR__).DIRECTORY_SEPARATOR.'tests'.DIRECTORY_SEPARATOR.'Support.php';

function cpu() : float {
	$usage = getrusage();
	return $usage['ru_utime.tv_sec'] * 1e3 + $usage['ru_utime.tv_usec'] / 1e3 + $usage['ru_stime.tv_sec'] * 1e3 + $usage['ru_stime.tv_usec'] / 1e3;
}

function probe(callable $callback,int $rounds = 3) : array {
	$wall = INF;
	$processor = INF;
	$peak = 0;
	$retained = 0;
	for($i = 0;$i < $rounds;$i++):
		$result = null;
		gc_collect_cycles();
		$before = memory_get_usage();
		memory_reset_peak_usage();
		$started = cpu();
		$time = hrtime(true);
		$result = $callback();
		$wall = min($wall,(hrtime(true) - $time) / 1e6);
		$processor = min($processor,cpu() - $started);
		$peak = memory_get_peak_usage() - $before;
		$retained = memory_get_usage() - $before;
	endfor;
	return array('wall'=>$wall,'cpu'=>$processor,'peak'=>$peak,'retained'=>$retained);
}

function updates(callable $make,int $count) : object {
	$peer = fn(int $id) : object => $make('peerUser',array('user_id'=>$id));
	$message = fn(int $i) : object => $make('message',array('id'=>$i,'from_id'=>$peer(1000 + $i),'peer_id'=>$peer(777),'date'=>1700000000 + $i,'message'=>str_repeat('Hello LiveProto ',4).$i,'out'=>boolval($i % 2 === 0),'entities'=>array($make('messageEntityBold',array('offset'=>0,'length'=>5)),$make('messageEntityUrl',array('offset'=>6,'length'=>9)),$make('messageEntityMentionName',array('offset'=>1,'length'=>2,'user_id'=>5))),'views'=>$i,'forwards'=>$i,'edit_date'=>$i,'grouped_id'=>$i * 7));
	$user = fn(int $i) : object => $make('user',array('id'=>$i,'access_hash'=>$i * 31,'first_name'=>'First'.$i,'last_name'=>'Last'.$i,'username'=>'user'.$i,'phone'=>'1555000'.$i,'bot'=>false,'verified'=>true,'status'=>$make('userStatusOnline',array('expires'=>1700000000))));
	return $make('updates',array('updates'=>array_map(fn(int $i) : object => $make('updateNewMessage',array('message'=>$message($i),'pts'=>$i,'pts_count'=>1)),range(1,$count)),'users'=>array_map($user,range(1,$count)),'chats'=>array(),'date'=>1700000000,'seq'=>1));
}

function compare(array $old,array $new) : void {
	$units = array('wall'=>array('ms',1),'cpu'=>array('ms',1),'peak'=>array('KB',1024),'retained'=>array('KB',1024),'files'=>array(strval(null),1),'bytes'=>array('KB',1024));
	printf('%-54s%-10s%16s%16s%12s'.PHP_EOL,'case','metric','classes','schema','change');
	foreach($old as $name => $metrics):
		foreach($metrics as $metric => $value):
			if(isset($new[$name][$metric]) and $metric !== 'bytes'):
				list($unit,$divisor) = $units[$metric];
				$change = $value > 0 ? sprintf('%+.1f %%',($new[$name][$metric] - $value) / $value * 100) : strval(null);
				printf('%-54s%-10s%16s%16s%12s'.PHP_EOL,$name,$metric,trim(number_format($value / $divisor,3).chr(32).$unit),trim(number_format($new[$name][$metric] / $divisor,3).chr(32).$unit),$change);
			endif;
		endforeach;
	endforeach;
}

$classes = boolval($mode === 'classes');

$artifact = (getenv('TLCACHE') ?: sys_get_temp_dir()).DIRECTORY_SEPARATOR.'liveproto-scale-'.$mode.'.bin';

\Tak\Liveproto\Compiler\Compiler::build($artifact,flags : $classes ? Schema::CLASSES : 0);

if($classes):
	Legacy::$reuse = (getenv('TLCACHE') ?: sys_get_temp_dir()).DIRECTORY_SEPARATOR.'liveproto-scale-classes';
	Legacy::folder();
endif;

$make = $classes ? fn(string $name,array $fields = array()) : object => new ('Tak\\Liveproto\\Tl\\Types\\Other\\'.ucfirst($name))($fields) : fn(string $name,array $fields = array()) : object => Schema::create($name,$fields);

$decode = ($classes or Suite::modern()) ? Legacy::decode(...) : function(string $data) : object {
	$offset = 0;
	return Decoder::object($data,$offset);
};

$results = array();

$files = count(get_included_files());

$results['first request'] = probe(function() use($classes,$artifact,$make,$decode) : object {
	$classes || Schema::load($artifact);
	$peer = $make('inputPeerUser',array('user_id'=>777000,'access_hash'=>-123456789));
	$request = $classes ? new \Tak\Liveproto\Tl\Functions\Messages\SendMessage(array('peer'=>$peer,'message'=>'Hello','random_id'=>42)) : Schema::method('messages.sendMessage')->create(array('peer'=>$peer,'message'=>'Hello','random_id'=>42));
	$request->read();
	return $decode($make('message',array('id'=>1,'peer_id'=>$make('peerUser',array('user_id'=>5)),'date'=>7,'message'=>'Hello'))->read());
},1);

$results['first request']['files'] = count(get_included_files()) - $files;

Schema::load($artifact);

$list = array_map(fn(object $tl) : array => array($tl->id,$tl->class()),iterator_to_array(Schema::all(),false));

mt_srand(7);

shuffle($list);

Schema::load($artifact);

gc_collect_cycles();

$files = count(get_included_files());

$before = memory_get_usage();

$started = cpu();

$time = hrtime(true);

$position = 0;

foreach(array(10,50,100,250,500,1000,2000,count($list)) as $count):
	for(;$position < $count;$position++):
		$classes ? new ($list[$position][1])() : Schema::id($list[$position][0])->create();
	endfor;
	$results[sprintf('%d distinct types in use',$count)] = array('wall'=>(hrtime(true) - $time) / 1e6,'cpu'=>cpu() - $started,'retained'=>memory_get_usage() - $before,'files'=>count(get_included_files()) - $files);
endforeach;

Schema::load($artifact);

foreach(array(1,10,100,1000,10000) as $count):
	$object = updates($make,$count);
	$data = $object->read();
	$name = sprintf('updates with %d messages and %d users',$count,$count);
	$rounds = $count >= 10000 ? 3 : ($count >= 1000 ? 10 : 50);
	$results['encode '.$name] = probe(fn() : string => $object->read(),$rounds) + array('bytes'=>strlen($data));
	$object = null;
	$results['decode '.$name] = probe(fn() : object => $decode($data),$rounds) + array('bytes'=>strlen($data));
endforeach;

foreach(array(10,1000,100000) as $count):
	$object = $make('msgsAck',array('msg_ids'=>range(1,$count)));
	$data = $object->read();
	$name = sprintf('msgsAck with %d ids',$count);
	$results['encode '.$name] = probe(fn() : string => $object->read(),20) + array('bytes'=>strlen($data));
	$object = null;
	$results['decode '.$name] = probe(fn() : object => $decode($data),20) + array('bytes'=>strlen($data));
endforeach;

$peer = $make('inputPeerUser',array('user_id'=>777000,'access_hash'=>-123456789));

$fields = array('peer'=>$peer,'message'=>str_repeat('Hello LiveProto ',4),'random_id'=>42,'silent'=>true,'entities'=>array($make('messageEntityBold',array('offset'=>0,'length'=>5))));

$request = $classes ? new \Tak\Liveproto\Tl\Functions\Messages\SendMessage($fields) : Schema::method('messages.sendMessage')->create($fields);

$message = updates($make,1)->updates[0]->message->read();

$results['1,000,000 messages.sendMessage requests'] = probe(function() use($request) : void {
	for($i = 0;$i < 1000000;$i++):
		$request->read();
	endfor;
},1);

$results['1,000,000 message responses'] = probe(function() use($decode,$message) : void {
	for($i = 0;$i < 1000000;$i++):
		$decode($message);
	endfor;
},1);

$results['whole run'] = array('peak'=>getrusage()['ru_maxrss'] * 1024);

echo json_encode($results,JSON_PRETTY_PRINT),PHP_EOL;

?>