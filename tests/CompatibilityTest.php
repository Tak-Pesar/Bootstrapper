<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Parser\Tl;

use Tak\Liveproto\Compiler\Parser;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\Decoder;

test('compatibility : the facade lists every plain declaration of a file',function() : void {
	runtime();
	foreach(Suite::sources() as $source):
		$parsed = Tl::parseFile($source);
		$expected = array('constructors'=>array(),'methods'=>array());
		foreach(Parser::fromString(file_get_contents($source),basename($source))->declarations as $declaration):
			if(is_null($declaration->id) === false and $declaration->isPlain()):
				$expected[$declaration->function ? 'methods' : 'constructors'] []= array($declaration->text,strval($declaration->id),$declaration->name,count($declaration->parameters),$declaration->result->text);
			endif;
		endforeach;
		foreach($expected as $kind => $items):
			same($items,array_map(fn(array $item) : array => array($item['raw'],$item['id'],$item[$kind === 'methods' ? 'method' : 'predicate'],count($item['params']),$item['type']),$parsed[$kind] ?? array()),'The '.$kind.' of '.basename($source).' are listed differently');
		endforeach;
	endforeach;
	$json = Suite::folder().DIRECTORY_SEPARATOR.'edge.json';
	$parsed = Tl::parseFile(current(Suite::sources('edge')),$json);
	same($parsed,json_decode(file_get_contents($json),true));
	truthy(str_contains(file_get_contents($json),chr(10).chr(9).chr(9).chr(123)) and str_contains(file_get_contents($json),str_repeat(chr(32),4)) === false);
	same(array('constructors','methods'),array_keys($parsed));
	same(array(17,5),array(count($parsed['constructors']),count($parsed['methods'])));
	same('23176346d1d16279c16ad9c6e3c2e52e412d004fda40916a9e31c674a1a8a31f',hash('sha256',json_encode($parsed)),'The listing of the fixture changed');
	same(false,in_array('pointNamed',array_column($parsed['constructors'],'predicate'),true));
	same(array('raw'=>'point#0000002a x:int y:int = Point;','id'=>'42','predicate'=>'point','params'=>array(array('name'=>'x','type'=>'int'),array('name'=>'y','type'=>'int')),'type'=>'Point'),$parsed['constructors'][array_search('point',array_column($parsed['constructors'],'predicate'),true)]);
});

test('compatibility : the facade describes types',function() : void {
	$types = array(
		'#'=>array(false,0,-1,true,false,'#'),
		'int'=>array(false,0,-1,false,false,'int'),
		'flags.0?true'=>array(true,1,0,false,false,'true'),
		'flags2.31?Vector<long>'=>array(true,2,31,false,true,'long'),
		'Vector<Vector<Point>>'=>array(false,0,-1,false,true,'Vector<Point>'),
		'messages.Messages'=>array(false,0,-1,false,false,'messages.Messages'),
		'flags.3?contacts.Link'=>array(true,1,3,false,false,'contacts.Link'),
		'!X'=>array(false,0,-1,false,false,'X'),
		'X'=>array(false,0,-1,false,false,'X'),
		'vector<future_salt>'=>array(false,0,-1,false,true,'future_salt'),
		'flags10.2?int'=>array(true,10,2,false,false,'int')
	);
	$keys = array('is_flag','flag_number','flag_index','flag_indicator','is_vector','type');
	foreach($types as $type => $expected):
		same(array_combine($keys,$expected),Tl::parseType($type,false),'The type '.$type.' is described differently');
		same(strtolower(end($expected)),Tl::parseType($type)['type']);
	endforeach;
	$checked = 0;
	foreach(Suite::program()->combinators as $combinator):
		foreach($combinator->declaration->parameters as $parameter):
			$parsed = Tl::parseType($parameter->text,false);
			same(array(is_null($parameter->flag) === false,intval($parameter->bit ?? -1),$parameter->type->isNat()),array($parsed['is_flag'],$parsed['flag_index'],$parsed['flag_indicator']),'The type '.$parameter->text.' is described differently');
			$checked++;
		endforeach;
	endforeach;
	truthy($checked > 8000,'Too few types : '.$checked);
	same(array(),Tl::parseType('Vector<'));
});

test('compatibility : every combinator of the real schemas survives a round trip',function() : void {
	runtime();
	Suite::schema();
	$sampler = new Sampler(Suite::program());
	$factory = fn(string $name,bool $function,array $fields) : object => ($function ? Schema::method($name) : Schema::constructor($name))->create($fields);
	mt_srand(1317);
	$bytes = 0;
	$checked = 0;
	foreach($sampler->combinators() as $combinator):
		for($i = 0;$i < 4;$i++):
			$sample = $sampler->sample($combinator);
			$data = $sampler->build($sample,$factory)->read();
			same(pack('V',$combinator->id),substr($data,0,4));
			$bytes += strlen($data);
			if($sample->function === false and in_array($sample->name,array('boolFalse','boolTrue','trueObject'),true) === false):
				$offset = 0;
				$decoded = Decoder::object($data,$offset);
				same(strlen($data),$offset);
				truthy(matches($sample,$decoded),'The decoded '.$sample->name.' differs from what was written');
				same($data,$decoded->read(),'The combinator '.$sample->name.' does not survive a round trip');
				$checked++;
			endif;
		endfor;
	endforeach;
	truthy($bytes > 1000000 and $checked > 7000);
});

test('compatibility : the wire format of the fixture is pinned',function() : void {
	runtime();
	Suite::schema('edge');
	$sampler = new Sampler(Suite::program('edge'));
	$factory = fn(string $name,bool $function,array $fields) : object => ($function ? Schema::method($name) : Schema::constructor($name))->create($fields);
	mt_srand(7);
	$context = hash_init('sha256');
	foreach($sampler->combinators() as $combinator):
		for($i = 0;$i < 4;$i++):
			$sample = $sampler->sample($combinator);
			$data = $sampler->build($sample,$factory)->read();
			hash_update($context,pack('V',strlen($data)).$data);
			if($sample->function === false and in_array($sample->name,array('boolFalse','boolTrue','trueObject'),true) === false):
				$offset = 0;
				hash_update($context,serialize(normalize(Decoder::object($data,$offset))));
			endif;
		endfor;
	endforeach;
	same('241df7407f0417d13d54523145bb800ab7e2713d3c8c3a415521da161f7fe025',hash_final($context),'The bytes written for the fixture changed');
});

test('compatibility : bare vectors are written without constructor ids',function() : void {
	runtime();
	Suite::schema();
	$salt = fn(int $index) : object => Schema::create('futureSalt',array('valid_since'=>$index,'valid_until'=>$index + 1,'salt'=>$index + 2));
	$salts = Schema::create('futureSalts',array('req_msg_id'=>1,'now'=>2,'salts'=>array($salt(10),$salt(20))));
	same(pack('VPVV',0xae500895,1,2,2).pack('VVP',10,11,12).pack('VVP',20,21,22),$salts->read());
	$offset = 0;
	$decoded = Decoder::object($salts->read(),$offset);
	same(array('futureSalt',20,22),array($decoded->salts[1]->getClass(),$decoded->salts[1]->valid_since,$decoded->salts[1]->salt));
	$sampler = new Sampler(Suite::program('edge'));
	Suite::schema('edge');
	mt_srand(99);
	$path = array_find($sampler->combinators(),fn(object $combinator) : bool => $combinator->name === 'shape.path');
	$checked = 0;
	for($i = 0;$i < 20;$i++):
		$sample = $sampler->sample($path);
		$data = $sampler->build($sample,fn(string $name,bool $function,array $fields) : object => ($function ? Schema::method($name) : Schema::constructor($name))->create($fields))->read();
		same(pack('VV',0x103,count($sample->fields['points'])),substr($data,0,8));
		foreach($sample->fields['points'] as $index => $point):
			same(pack('VV',$point->fields['x'],$point->fields['y']),substr($data,8 + ($index << 3),8));
			$checked++;
		endforeach;
		$offset = 0;
		$decoded = Decoder::object($data,$offset);
		truthy(matches($sample,$decoded));
		same($data,$decoded->read());
	endfor;
	truthy($checked > 0);
});

?>