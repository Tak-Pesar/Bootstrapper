<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Parser\Tl;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\TLObject;

use Tak\Liveproto\Tl\Decoder;

test('compatibility : the facade parses files like the regex parser',function() : void {
	foreach(Suite::sources() as $source):
		$expected = Reference::parseFile($source);
		$actual = Tl::parseFile($source);
		same(array_keys($expected),array_keys($actual));
		foreach($expected as $kind => $items):
			same(count($items),count($actual[$kind]),'The number of '.$kind.' in '.basename($source).' differs');
			foreach($items as $index => $item):
				same($item,$actual[$kind][$index]);
			endforeach;
		endforeach;
	endforeach;
	$json = Suite::folder().DIRECTORY_SEPARATOR.'edge.json';
	$parsed = Tl::parseFile(current(Suite::sources('edge')),$json);
	same($parsed,json_decode(file_get_contents($json),true));
	truthy(str_contains(file_get_contents($json),chr(10).chr(9).chr(9).chr(123)) and str_contains(file_get_contents($json),str_repeat(chr(32),4)) === false);
	same(array('constructors','methods'),array_keys($parsed));
	same(false,in_array('pointNamed',array_column($parsed['constructors'],'predicate'),true));
	same(array('raw'=>'point#0000002a x:int y:int = Point;','id'=>'42','predicate'=>'point','params'=>array(array('name'=>'x','type'=>'int'),array('name'=>'y','type'=>'int')),'type'=>'Point'),$parsed['constructors'][array_search('point',array_column($parsed['constructors'],'predicate'),true)]);
});

test('compatibility : the facade parses types like the regex parser',function() : void {
	$types = array('#','int','flags.0?true','flags2.31?Vector<long>','Vector<Vector<Point>>','messages.Messages','flags.3?contacts.Link','!X','X','vector<future_salt>','flags10.2?int');
	foreach(Suite::sources() as $source):
		foreach(Reference::parseFile($source) as $items):
			foreach($items as $item):
				$types = array_merge($types,array($item['type']),array_column($item['params'],'type'));
			endforeach;
		endforeach;
	endforeach;
	$types = array_unique($types);
	truthy(count($types) > 1000,'Too few types : '.count($types));
	foreach($types as $type):
		same(Reference::parseType($type),Tl::parseType($type),'The type '.$type.' is parsed differently');
		same(Reference::parseType($type,false),Tl::parseType($type,false),'The type '.$type.' is parsed differently');
	endforeach;
	same(array(),Tl::parseType('Vector<'));
});

test('compatibility : the bridge still generates the classes',function() : void {
	$files = Legacy::files();
	Suite::schema();
	$expected = array();
	foreach(Schema::all() as $tl):
		$expected[implode(DIRECTORY_SEPARATOR,array_slice(explode(chr(92),$tl->class()),3)).'.php'] = true;
	endforeach;
	$generated = array_filter(array_keys($files),fn(string $file) : bool => $file !== 'All.php');
	same(count($expected),count($generated));
	foreach($generated as $file):
		truthy(array_key_exists($file,$expected),'The file '.$file.' was not expected');
		truthy($files[$file] > 100);
	endforeach;
	same(Suite::modern() === false,array_key_exists('All.php',$files));
	$class = file_get_contents(Legacy::folder().DIRECTORY_SEPARATOR.'Types'.DIRECTORY_SEPARATOR.'Other'.DIRECTORY_SEPARATOR.'InputPeerUser.php');
	truthy(str_contains($class,'final class InputPeerUser extends Instance') and str_contains($class,'public function request(int $user_id,int $access_hash) : Binary') and str_contains($class,'public function response(Binary $reader) : object'));
	same(pack('VPP',0xdde8a54c,5,6),Legacy::create(Schema::constructor('inputPeerUser'),array('user_id'=>5,'access_hash'=>6))->read());
});

test('compatibility : the facade describes generic objects like generated ones',function() : void {
	Suite::schema();
	Legacy::folder();
	foreach(Schema::all() as $tl):
		$legacy = Tl::parseDocComment(Legacy::create($tl));
		$generic = Tl::parseDocComment(new TLObject(array(),$tl));
		same($legacy['return'],$generic['return']);
		same($legacy['param'] ?? array(),$generic['param'],'The parameters of '.$tl->name.' are described differently');
		same(Tl::parseReturn(Legacy::create($tl)),Tl::parseReturn(new TLObject(array(),$tl)));
		same(Legacy::create($tl)->getClass(),new TLObject(array(),$tl)->getClass());
	endforeach;
});

test('compatibility : binary output and decoded objects match the generated classes',function() : void {
	$sampler = new Sampler(Suite::program());
	mt_srand(1317);
	$samples = array();
	foreach($sampler->combinators() as $combinator):
		for($i = 0;$i < 4;$i++):
			$sample = $sampler->sample($combinator);
			if($sampler->isLegacySafe($sample)):
				$samples []= $sample;
			endif;
		endfor;
	endforeach;
	truthy(count($samples) > 10000,'Too few samples : '.count($samples));
	Legacy::folder();
	Suite::schema('real',Schema::CLASSES);
	$expected = array();
	foreach($samples as $index => $sample):
		$object = $sampler->build($sample,fn(string $name,bool $function,array $fields) : object => Legacy::create($function ? Schema::method($name) : Schema::constructor($name),$fields));
		truthy($object instanceof TLObject === false);
		$data = $object->read();
		$expected[$index] = array($data,($sample->function or in_array($sample->name,array('boolFalse','boolTrue','trueObject'),true)) ? null : normalize(Legacy::decode($data)));
	endforeach;
	Suite::schema();
	$bytes = 0;
	foreach($samples as $index => $sample):
		$object = $sampler->build($sample,fn(string $name,bool $function,array $fields) : object => ($function ? Schema::method($name) : Schema::constructor($name))->create($fields));
		truthy($object instanceof TLObject);
		$data = $object->read();
		same($expected[$index][0],$data,'The bytes of '.$sample->name.' differ from the generated class');
		$bytes += strlen($data);
		if(is_null($expected[$index][1]) === false):
			$offset = 0;
			$decoded = Decoder::object($data,$offset);
			same(strlen($data),$offset);
			same($expected[$index][1],normalize($decoded),'The decoded '.$sample->name.' differs from the generated class');
			same($data,$decoded->read(),'The combinator '.$sample->name.' does not survive a round trip');
		endif;
	endforeach;
	truthy($bytes > 1000000);
});

test('compatibility : bare vectors are written without constructor ids',function() : void {
	Suite::schema();
	$salt = fn(int $index) : object => Schema::create('futureSalt',array('valid_since'=>$index,'valid_until'=>$index + 1,'salt'=>$index + 2));
	$salts = Schema::create('futureSalts',array('req_msg_id'=>1,'now'=>2,'salts'=>array($salt(10),$salt(20))));
	same(pack('VPVV',0xae500895,1,2,2).pack('VVP',10,11,12).pack('VVP',20,21,22),$salts->read());
	$offset = 0;
	$decoded = Decoder::object($salts->read(),$offset);
	same(array('futureSalt',20,22),array($decoded->salts[1]->getClass(),$decoded->salts[1]->valid_since,$decoded->salts[1]->salt));
	$sampler = new Sampler(Suite::program());
	mt_srand(99);
	$checked = 0;
	foreach($sampler->combinators() as $combinator):
		for($i = 0;$i < 4;$i++):
			$sample = $sampler->sample($combinator);
			if($sampler->isLegacySafe($sample) === false):
				$data = $sampler->build($sample,fn(string $name,bool $function,array $fields) : object => ($function ? Schema::method($name) : Schema::constructor($name))->create($fields))->read();
				$offset = 0;
				same($data,Decoder::object($data,$offset)->read(),'The combinator '.$combinator->name.' does not survive a round trip');
				$checked++;
			endif;
		endfor;
	endforeach;
	truthy($checked > 0);
});

?>