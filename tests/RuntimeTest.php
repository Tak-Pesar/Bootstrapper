<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\Descriptor;

use Tak\Liveproto\Tl\Encoder;

use Tak\Liveproto\Tl\Decoder;

use Tak\Liveproto\Tl\TLObject;

function decode(string $data) : mixed {
	$offset = 0;
	$object = Decoder::object($data,$offset);
	same(strlen($data),$offset,'The decoder did not consume the whole data');
	return $object;
}

function hex(string ...$parts) : string {
	return hex2bin(str_replace(chr(32),strval(null),implode($parts)));
}

test('runtime : encodes primitives exactly',function() : void {
	Suite::schema('edge');
	same(hex('2a000000 01000000 02000000'),Schema::create('point',array('x'=>1,'y'=>2))->read());
	same(hex('2a000000 ffffffff feffffff'),Schema::create('point',array('x'=>-1,'y'=>0xfffffffe))->read());
	$numbers = Schema::create('numbers',array('a'=>7,'b'=>-2,'c'=>1.5,'d'=>'1','e'=>'2','f'=>3,'g'=>strval(null),'h'=>'abc','i'=>true));
	$data = $numbers->read();
	same(hex('01020000 07000000 feffffffffffffff 000000000000f83f'),substr($data,0,24));
	same(hex('00000000 03616263 b5757299'),substr($data,-12));
	same(24 + 16 + 32 + 64 + 12,strlen($data));
	same(array('_'=>'numbers','a'=>7,'b'=>-2,'c'=>1.5,'d'=>'1','e'=>'2','f'=>'3','g'=>strval(null),'h'=>'abc','i'=>true),decode($data)->toArray());
	same(hex('379779bc'),substr(Schema::create('numbers',array('a'=>7,'b'=>-2,'c'=>1,'d'=>'1','e'=>'2','f'=>3,'g'=>strval(null),'h'=>'abc','i'=>false))->read(),-4));
	$big = '170141183460469231731687303715884105727';
	same($big,decode($numbers->with(array('d'=>$big) + $numbers->toArray())->stream(true)->read())->d);
});

test('runtime : pads strings of every length',function() : void {
	Suite::schema('edge');
	foreach(array(0,1,2,3,4,5,252,253,254,255,256,257,65535,65536,70001) as $length):
		$value = str_repeat(chr(0xab),$length);
		$data = Schema::create('pQInnerData',array('pq'=>$value))->read();
		same(0,strlen($data) % 4,'A string of '.$length.' bytes is not aligned');
		same(4 + ($length < 254 ? 1 : 4) + $length + (4 - (($length < 254 ? 1 : 4) + $length) % 4) % 4,strlen($data));
		same($length < 254 ? chr($length) : chr(254).substr(pack('V',$length),0,3),substr($data,4,$length < 254 ? 1 : 4));
		same($value,decode($data)->pq);
	endforeach;
});

test('runtime : encodes vectors of every kind',function() : void {
	Suite::schema('edge');
	$lists = Schema::create('lists',array('ints'=>array(1,2,3),'longs'=>array(-1,5),'doubles'=>array(0.5,-2.25,3),'strings'=>array('a','bc',strval(null)),'bools'=>array(true,false),'bigs'=>array('5','6'),'nested'=>array(array(1,2),array(),array(3))));
	$data = $lists->read();
	same(hex('02020000','15c4b51c 03000000 01000000 02000000 03000000','15c4b51c 02000000 ffffffffffffffff 0500000000000000'),substr($data,0,48));
	same(hex('15c4b51c 03000000','15c4b51c 02000000 0100000000000000 0200000000000000','15c4b51c 00000000','15c4b51c 01000000 0300000000000000'),substr($data,-56));
	same(array('ints'=>array(1,2,3),'longs'=>array(-1,5),'doubles'=>array(0.5,-2.25,3.0),'strings'=>array('a','bc',strval(null)),'bools'=>array(true,false),'bigs'=>array('5','6'),'nested'=>array(array(1,2),array(),array(3))),array_slice(decode($data)->toArray(),1));
	$empty = Schema::create('lists',array_fill_keys(array('ints','longs','doubles','strings','bools','bigs','nested'),array()));
	same(pack('V',0x202).str_repeat(hex('15c4b51c 00000000'),7),$empty->read());
	same(array_fill_keys(array('ints','longs','doubles','strings','bools','bigs','nested'),array()),array_slice(decode($empty->read())->toArray(),1));
	$keyed = Schema::create('lists',array('ints'=>array(5=>1,9=>2),'longs'=>array('x'=>7)) + $empty->toArray());
	same(array(array(1,2),array(7)),array(decode($keyed->stream(true)->read())->ints,decode($keyed->stream(true)->read())->longs));
});

test('runtime : packs flags into bitmasks',function() : void {
	Suite::schema('edge');
	$options = fn(array $fields) : string => Schema::create('options',$fields)->read();
	same(hex('03020000 00000000 00000000'),$options(array()));
	same(hex('03020000 00000000 00000000'),$options(array('a'=>null,'d'=>false,'g'=>null)));
	same(hex('03020000 01000000 00000000 09000000'),$options(array('a'=>9)));
	same(hex('03020000 00000000 01000000 0900000000000000'),$options(array('b'=>9)));
	same(hex('03020000 00000080 00000000 01780000'),$options(array('c'=>'x')));
	same(hex('03020000 00000000 00000080'),$options(array('d'=>true)));
	same(hex('03020000 20000000 00000000 15c4b51c 00000000'),$options(array('e'=>array())));
	same(hex('03020000 00000000 20000000 379779bc'),$options(array('f'=>false)));
	same(hex('03020000 21000080 21000080 09000000 0800000000000000 01780000 15c4b51c 01000000 04000000 b5757299'),$options(array('f'=>true,'e'=>array(4),'d'=>true,'c'=>'x','b'=>8,'a'=>9)));
	same(array('_'=>'options','a'=>null,'b'=>null,'c'=>null,'d'=>false,'e'=>null,'f'=>null,'g'=>null),decode($options(array()))->toArray());
	same(array('_'=>'options','a'=>9,'b'=>8,'c'=>'x','d'=>true,'e'=>array(4),'f'=>true,'g'=>null),decode($options(array('f'=>true,'e'=>array(4),'d'=>true,'c'=>'x','b'=>8,'a'=>9)))->toArray());
	$numbers = Schema::create('numbers',array('a'=>7,'b'=>-2,'c'=>1.5,'d'=>'1','e'=>'2','f'=>3,'g'=>strval(null),'h'=>'abc','i'=>true));
	same('numbers',decode($options(array('g'=>$numbers)))->g->getClass());
	same(hex('03020000 40000000 00000000').$numbers->read(),$options(array('g'=>$numbers)));
});

test('runtime : keeps the behaviour of fields sharing a flag bit',function() : void {
	Suite::schema('edge');
	$point = Schema::create('point',array('x'=>1,'y'=>2));
	$group = fn(array $fields) : string => Schema::create('shape.group',$fields)->read();
	same(hex('04010000 01000000'),$group(array('hidden'=>true)));
	same(hex('04010000 01000000'),$group(array('locked'=>true,'hidden'=>false)));
	same(array(true,true),array(decode($group(array('hidden'=>true)))->hidden,decode($group(array('hidden'=>true)))->locked));
	same(hex('04010000 08000000 01000000 02000000 000000000000f03f'),$group(array('origin'=>$point,'scale'=>1.0)));
	$decoded = decode($group(array('origin'=>$point,'scale'=>1.0,'label'=>'l','children'=>array(Schema::create('shape.circle',array('center'=>$point,'radius'=>2.0))))));
	same(array('point',1.0,'l','shape.circle',false),array($decoded->origin->getClass(),$decoded->scale,$decoded->label,$decoded->children[0]->getClass(),$decoded->hidden));
});

test('runtime : handles bare types and nested objects',function() : void {
	Suite::schema('edge');
	$point = fn(int $x,int $y) : object => Schema::create('point',array('x'=>$x,'y'=>$y));
	$size = Schema::create('size',array('w'=>1.0,'h'=>2.0));
	$path = Schema::create('shape.path',array('points'=>array($point(1,2),$point(3,4)),'sizes'=>array($size),'closed'=>true));
	same(hex('03010000','02000000 01000000 02000000 03000000 04000000','01000000 000000000000f03f 0000000000000040','b5757299'),$path->read());
	$decoded = decode($path->read());
	same(array('point','point','size'),array($decoded->points[0]->getClass(),$decoded->points[1]->getClass(),$decoded->sizes[0]->getClass()));
	same(array(3,4,2.0,true),array($decoded->points[1]->x,$decoded->points[1]->y,$decoded->sizes[0]->h,$decoded->closed));
	throws(\TypeError::class,fn() : string => Schema::create('shape.path',array('points'=>array($size),'sizes'=>array(),'closed'=>true))->read(),'shape.path::request() : Argument $points must be the constructor point');
	$polygon = Schema::create('shape.polygon',array('points'=>array($point(1,2)),'holes'=>array(array($point(3,4)),array())));
	same(hex('02010000','15c4b51c 01000000 2a000000 01000000 02000000','15c4b51c 02000000 15c4b51c 01000000 2a000000 03000000 04000000 15c4b51c 00000000'),$polygon->read());
	same(4,decode($polygon->read())->holes[0][0]->y);
	$lists = Schema::create('lists',array_fill_keys(array('ints','longs','doubles','strings','bools','bigs','nested'),array()));
	$wrapper = Schema::create('wrapper',array('inner'=>$polygon,'any'=>$lists));
	same(pack('V',0x205).$polygon->read().$lists->read(),$wrapper->read());
	same(array('shape.polygon','lists'),array(decode($wrapper->read())->inner->getClass(),decode($wrapper->read())->any->getClass()));
	same(array(true,false),array(decode(pack('V',0x205).hex('b5757299').$lists->read())->inner,decode(pack('V',0x205).hex('379779bc').$lists->read())->inner));
	same(array(1,2),array_map(fn(object $item) : int => $item->x,decode(pack('V',0x205).hex('15c4b51c 02000000').$point(1,0)->read().$point(2,0)->read().$lists->read())->inner));
});

test('runtime : serializes requests with positional and named arguments',function() : void {
	Suite::schema('edge');
	$circle = Schema::create('shape.circle',array('center'=>Schema::create('point',array('x'=>1,'y'=>2)),'radius'=>3.0));
	$draw = Schema::method('shape.draw')->create();
	$expected = hex('01040000 01000000').$circle->read();
	same($expected,$draw->request(shape : $circle,fast : true)->read());
	same($expected,$draw->request($circle,true)->read());
	same($expected,$draw->request($circle,fast : true)->read());
	same($expected,$draw(fast : true,shape : $circle)->read());
	same($expected,$draw->with(array('shape'=>$circle,'fast'=>true))->read());
	same($expected,Encoder::encode(Schema::method('shape.draw'),array('fast'=>true,'shape'=>$circle)));
	same(hex('01040000 00000000').$circle->read(),$draw->request($circle)->read());
	same(hex('01040000 00000000').$circle->read(),$draw->request($circle,false,'ignored')->read());
	same(hex('03040000'),Schema::method('shape.count')->create()->read());
	same(hex('04040000').$circle->read().$expected,Schema::method('invokeWithShape')->create(array('shape'=>$circle,'query'=>$draw->with(array('shape'=>$circle,'fast'=>true))))->read());
	$decoded = decode($expected);
	same(array('shape.draw',true,'shape.circle'),array($decoded->getClass(),$decoded->fast,$decoded->shape->getClass()));
});

test('runtime : decodes method results from their return types',function() : void {
	Suite::schema('edge');
	$result = function(string $method,string $data) : mixed {
		$offset = 0;
		$value = Decoder::result(Schema::method($method),$data,$offset);
		same(strlen($data),$offset);
		return $value;
	};
	$point = Schema::create('point',array('x'=>1,'y'=>2));
	same(true,$result('shape.draw',hex('b5757299')));
	same(false,$result('shape.draw',hex('379779bc')));
	same(array(1,2,3),$result('shape.count',hex('15c4b51c 03000000 01000000 02000000 03000000')));
	same(array('point','point'),array_map(fn(object $item) : string => $item->getClass(),$result('shape.list',hex('15c4b51c 02000000').$point->read().$point->read())));
	same(array('point',2),array($result('echo',$point->read())->getClass(),$result('invokeWithShape',$point->read())->y));
	throws(\RuntimeException::class,fn() : mixed => $result('shape.count',hex('2a000000 00000000')),'The constructor id of the vector is wrong : 2a');
});

test('runtime : rejects invalid arguments',function() : void {
	Suite::schema('edge');
	$point = fn(array $fields) : string => Schema::create('point',$fields)->read();
	throws(\ArgumentCountError::class,fn() : string => $point(array('x'=>1)),'point::request() : Argument $y is required');
	throws(\TypeError::class,fn() : string => $point(array('x'=>1,'y'=>null)),'point::request() : Argument $y must be of type int , null given');
	throws(\TypeError::class,fn() : string => $point(array('x'=>'1','y'=>2)),'point::request() : Argument $x must be of type int , string given');
	throws(\TypeError::class,fn() : string => $point(array('x'=>1.0,'y'=>2)),'Argument $x must be of type int , float given');
	throws(\Error::class,fn() : string => $point(array('x'=>1,'y'=>2,'z'=>3)),'point::request() : Unknown named parameter $z');
	throws(\Error::class,fn() : object => Schema::create('point')->request(1,2,x : 3),'point::request() : Named parameter $x overwrites previous argument');
	throws(\TypeError::class,fn() : string => Schema::create('size',array('w'=>'1','h'=>2))->read(),'Argument $w must be of type float , string given');
	throws(\TypeError::class,fn() : string => Schema::create('pQInnerData',array('pq'=>5))->read(),'Argument $pq must be of type string , int given');
	throws(\TypeError::class,fn() : string => Schema::create('shape.circle',array('center'=>array(),'radius'=>1.0))->read(),'Argument $center must be of type object , array given');
	throws(\TypeError::class,fn() : string => Schema::create('options',array('d'=>1))->read(),'Argument $d must be of type bool , int given');
	throws(\TypeError::class,fn() : string => Schema::create('options',array('e'=>5))->read(),'Argument $e must be of type array , int given');
	throws(\TypeError::class,fn() : string => Schema::create('options',array('f'=>1))->read(),'Argument $f must be of type bool , int given');
	throws(\TypeError::class,fn() : string => Schema::create('shape.polygon',array('points'=>array(5),'holes'=>array()))->read(),'Argument $points must be of type object[] , int given');
	throws(\LogicException::class,fn() : string => new TLObject(array('x'=>1))->read(),'The object is not bound to any constructor');
});

test('runtime : rejects invalid data',function() : void {
	Suite::schema('edge');
	throws(\Exception::class,fn() : mixed => decode(hex('78563412 00000000')),'Constructor 12345678 not found');
	throws(\Throwable::class,fn() : mixed => decode(hex('2a000000 01000000')));
	throws(\Throwable::class,fn() : mixed => decode(hex('04020000 05')));
	throws(\RuntimeException::class,fn() : mixed => decode(hex('02020000 15c4b51c ffffff7f 01000000')),'The vector claims 2147483647 items but only 4 bytes are left');
	throws(\RuntimeException::class,fn() : mixed => decode(hex('02020000 15c4b51c 02000000 01000000')),'Unexpected end of data while reading a vector of 2 items');
	throws(\RuntimeException::class,fn() : mixed => decode(hex('02020000 2a000000 00000000')),'The constructor id of the vector is wrong : 2a');
});

test('runtime : behaves like any other instance',function() : void {
	Suite::schema('edge');
	$point = Schema::create('point',array('x'=>1,'y'=>2));
	same(array('point','Point',array('_'=>'point','x'=>1,'y'=>2),'{"_":"point","x":1,"y":2}'),array($point->getClass(),$point->getType(),$point->toArray(),json_encode($point)));
	$point->x = 5;
	$point['y'] = 6;
	same(array(5,6,true,false,null),array($point['x'],$point->y,isset($point->x),isset($point->z),$point->z));
	same(hex('2a000000 05000000 06000000'),$point->stream(true)->read());
	unset($point->z);
	$copy = $point->with(array('x'=>8,'y'=>9));
	same(array(5,8,true),array($point->x,$copy->x,$copy->getDescriptor() === $point->getDescriptor()));
	$named = $point->clone(Schema::create('pointNamed'));
	same(array('pointNamed',5,6),array($named->getClass(),$named->x,$named->y));
	throws(\ArgumentCountError::class,fn() : string => $named->read(),'Argument $name is required');
	$circle = Schema::create('shape.circle',array('center'=>$point,'radius'=>1.5));
	$restored = unserialize(serialize(array('state'=>$circle)))['state'];
	truthy($restored instanceof TLObject);
	same(array('shape.circle','point',5,$circle->read()),array($restored->getClass(),$restored->center->getClass(),$restored->center->x,$restored->read()));
	same($circle->getDescriptor(),$restored->getDescriptor());
	$draw = unserialize(serialize(Schema::method('shape.draw')->create(array('shape'=>$circle))));
	same(array('shape.draw',true,hex('01040000 00000000').$circle->read()),array($draw->getClass(),$draw->getDescriptor()->function,$draw->read()));
	$exported = eval('return '.var_export($circle,true).';');
	same(array('shape.circle',$circle->read()),array($exported->getClass(),$exported->read()));
	same(strval(null),new TLObject(array('x'=>1))->getClass());
	same(strval(null),unserialize(serialize(new TLObject(array('x'=>1))))->getClass());
});

test('runtime : decoded objects store only the fields that were sent',function() : void {
	Suite::schema('edge');
	$data = Schema::create('options',array('a'=>7,'f'=>true))->read();
	$options = decode($data);
	$expected = array('_'=>'options','a'=>7,'b'=>null,'c'=>null,'d'=>false,'e'=>null,'f'=>true,'g'=>null);
	same($expected,$options->toArray());
	same(json_encode($expected),json_encode($options));
	same(array_slice($expected,1),$options->__debugInfo());
	same(array('a'=>7,'f'=>true),unserialize(serialize($options))->__serialize()['sdtClass']);
	same($expected,unserialize(serialize($options))->toArray());
	$exported = eval('return '.var_export($options,true).';');
	same($expected,$exported->toArray());
	same(array(true,false,true,false,true,true,false),array(isset($options->a),isset($options->b),isset($options->d),isset($options['c']),isset($options['d']),isset($options->f),isset($options->nothing)));
	same(array(7,null,false,null,false,true,null),array($options->a,$options->b,$options->d,$options['c'],$options['d'],$options->f,$options->nothing));
	throws(\Error::class,fn() : string => $options->read(),'Unknown named parameter $nothing');
	unset($options->nothing);
	same($data,$options->read());
	$options->d = null;
	same(array(false,null),array(isset($options->d),$options->d));
	$options->d = true;
	$options->b = 9;
	same(array_replace($expected,array('b'=>9,'d'=>true)),$options->toArray());
	same(Schema::create('options',array('a'=>7,'b'=>9,'d'=>true,'f'=>true))->read(),$options->read());
	$local = Schema::create('options',array('a'=>7));
	same(array(array('_'=>'options','a'=>7),false,null),array($local->toArray(),isset($local->d),$local->d));
	$copy = decode($data)->clone(Schema::create('options'));
	same($expected,$copy->toArray());
	Suite::schema();
	$message = Schema::create('message',array('id'=>1,'peer_id'=>Schema::create('peerUser',array('user_id'=>1)),'date'=>1,'message'=>'x'))->read();
	$usage = memory_get_usage();
	$decoded = decode($message);
	$usage = memory_get_usage() - $usage;
	truthy($usage < 1536,'A decoded message takes '.$usage.' bytes');
	same(array(false,null,'x',50),array($decoded->out,$decoded->media,$decoded->message,count($decoded->toArray())));
});

test('runtime : revives objects stored by older sessions',function() : void {
	Suite::schema();
	$legacy = fn(string $class,string $fields) : string => 'O:'.strlen($class).':"'.$class.'":1:{s:11:"'.chr(0).'*'.chr(0).'sdtClass";'.$fields.'}';
	$peer = $legacy('Tak\\Liveproto\\Tl\\Types\\Other\\PeerUser','a:1:{s:7:"user_id";i:5;}');
	$message = $legacy('Tak\\Liveproto\\Tl\\Types\\Other\\Message','a:4:{s:2:"id";i:9;s:7:"peer_id";'.$peer.'s:7:"message";s:2:"hi";s:4:"date";i:7;}');
	$method = $legacy('Tak\\Liveproto\\Tl\\Functions\\Messages\\GetMessages','a:1:{s:2:"id";a:0:{}}');
	$foreign = 'O:11:"Other\\Thing":1:{s:1:"a";i:1;}';
	$data = TLObject::revive(unserialize('a:4:{s:5:"state";'.$message.'s:4:"list";a:1:{i:0;'.$peer.'}s:6:"method";'.$method.'s:7:"foreign";'.$foreign.'}',array('allowed_classes'=>false)));
	truthy($data['state'] instanceof TLObject and $data['state']->peer_id instanceof TLObject and $data['list'][0] instanceof TLObject);
	same(array('message','peerUser',5,'hi','peerUser'),array($data['state']->getClass(),$data['state']->peer_id->getClass(),$data['state']->peer_id->user_id,$data['state']->message,$data['list'][0]->getClass()));
	same(array('messages.getMessages',true),array($data['method']->getClass(),$data['method']->getDescriptor()->function));
	truthy($data['foreign'] instanceof \__PHP_Incomplete_Class);
	same(Schema::create('message',array('id'=>9,'peer_id'=>Schema::create('peerUser',array('user_id'=>5)),'message'=>'hi','date'=>7))->read(),$data['state']->read());
	$object = TLObject::revive((object) array('peer'=>unserialize($peer,array('allowed_classes'=>false)),'plain'=>1));
	same(array('peerUser',1),array($object->peer->getClass(),$object->plain));
	same(array(1,'a',null),array(TLObject::revive(1),TLObject::revive('a'),TLObject::revive(null)));
});

test('runtime : round trips random samples of the edge schema',function() : void {
	Suite::schema('edge');
	$sampler = new Sampler(Suite::program('edge'));
	$factory = fn(string $name,bool $function,array $fields) : object => ($function ? Schema::method($name) : Schema::constructor($name))->create($fields);
	mt_srand(20240229);
	foreach($sampler->combinators() as $combinator):
		for($i = 0;$i < 25;$i++):
			$object = $sampler->build($sampler->sample($combinator),$factory);
			$data = $object->read();
			$decoded = decode($data);
			if(is_bool($decoded)):
				same($combinator->name !== 'boolFalse',$decoded);
				continue;
			endif;
			same($combinator->name,$decoded->getClass());
			same($data,$decoded->read(),'The combinator '.$combinator->name.' does not survive a round trip');
			same(normalize($decoded),normalize(decode($decoded->read())));
		endfor;
	endforeach;
});

?>