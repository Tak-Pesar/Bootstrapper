<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Compiler\Combinator;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\Descriptor;

use Tak\Liveproto\Tl\TLObject;

use Tak\Liveproto\Tl\Opcode;

test('schema : reads layers , flags and the fingerprint from the header',function() : void {
	$path = Suite::schema();
	preg_match('~^// LAYER (\d+)~m',Suite::contents()['api.tl'],$api);
	preg_match('~^// LAYER (\d+)~m',Suite::contents()['secret.tl'],$secret);
	same(intval($api[1]),Schema::layer());
	same(intval($secret[1]),Schema::layer(true));
	same(false,Schema::classes());
	same(bin2hex(Schema::header(file_get_contents($path))['fingerprint']),Schema::fingerprint());
	Suite::schema('real',Schema::CLASSES);
	same(true,Schema::classes());
	Suite::schema('edge');
	throws(\Exception::class,fn() : int => Schema::layer(),'The desired layer was not found');
	throws(\Exception::class,fn() : int => Schema::layer(true),'The desired layer was not found');
});

test('schema : finds every combinator by its constructor id',function() : void {
	Suite::schema();
	$first = array();
	foreach(Suite::program()->combinators as $combinator):
		$first[$combinator->id] ??= $combinator;
	endforeach;
	foreach($first as $id => $combinator):
		$tl = Schema::id($id);
		same(array($id,$combinator->name,$combinator->predicate,$combinator->type,$combinator->function,$combinator->layer),array($tl->id,$tl->name,$tl->predicate,$tl->type,$tl->function,$tl->layer));
		truthy($tl === Schema::find($id),'The descriptor of '.$combinator->name.' is not cached');
	endforeach;
	$signed = unpack('l',pack('V',0xdde8a54c))[true];
	truthy($signed < 0);
	same('inputPeerEmpty',Schema::id(0x7f3b18ea)->name);
	same('inputPeerUser',Schema::id(0xdde8a54c)->name);
	same(Schema::id(0xdde8a54c),Schema::find($signed));
	same(null,Schema::find(0x12345678));
	same(null,Schema::find(0));
	same(null,Schema::find(0xffffffff));
	throws(\Exception::class,fn() : Descriptor => Schema::id(0x12345678),'Constructor 12345678 not found ( layer : '.Schema::layer().' ) !');
});

test('schema : finds every combinator by its name',function() : void {
	Suite::schema();
	$last = array();
	foreach(Suite::program()->combinators as $combinator):
		$last[intval($combinator->function).chr(32).strtolower($combinator->name)] = $combinator;
	endforeach;
	foreach($last as $combinator):
		$tl = $combinator->function ? Schema::method($combinator->name) : Schema::constructor($combinator->name);
		truthy(is_null($tl) === false,'The combinator '.$combinator->name.' was not found');
		same(array($combinator->id,$combinator->name,$combinator->function,$combinator->layer),array($tl->id,$tl->name,$tl->function,$tl->layer));
		same($tl,$combinator->function ? Schema::method(strtoupper($combinator->name)) : Schema::constructor(ucfirst($combinator->name)));
	endforeach;
	same(count($last),iterator_count(Schema::all()));
	$names = array_map(fn(Descriptor $tl) : string => intval($tl->function).chr(32).strtolower($tl->name),iterator_to_array(Schema::all(),false));
	$expected = array_keys($last);
	sort($names);
	sort($expected);
	same($expected,$names);
	same(null,Schema::method('messages.nothing'));
	same(null,Schema::constructor('nothing'));
	same(null,Schema::method('message'));
	same(null,Schema::constructor('messages.sendMessage'));
	same(null,Schema::method(strval(null)));
	throws(\Exception::class,fn() : object => Schema::create('nothing'),'The constructor nothing not found !');
});

test('schema : keeps the first declaration of an id and the last of a name',function() : void {
	Suite::schema('edge');
	same(array('versioned',1,array('a'=>'int')),array(Schema::id(0x301)->name,Schema::id(0x301)->layer,Schema::id(0x301)->params));
	same(array('versioned',2,array('a'=>'int','b'=>'string')),array(Schema::id(0x302)->name,Schema::id(0x302)->layer,Schema::id(0x302)->params));
	same(0x302,Schema::constructor('versioned')->id);
	same(Schema::id(0x302),Schema::constructor('VERSIONED'));
	same(0,Schema::id(0x2a)->layer);
});

test('schema : describes fields for the runtime',function() : void {
	Suite::schema('edge');
	$tl = Schema::constructor('options');
	same(array(0x203,'options','options','Options',false),array($tl->id,$tl->name,$tl->predicate,$tl->type,$tl->function));
	same(pack('V',0x203),$tl->header);
	same(array(
		array(Opcode::FLAGS,'flags',0xff,0,0),
		array(Opcode::FLAGS,'flags2',0xff,0,1),
		array(Opcode::INT,'a',0,1,null),
		array(Opcode::LONG,'b',1,1,null),
		array(Opcode::BYTES,'c',0,1 << 31,null),
		array(Opcode::TRUE,'d',1,1 << 31,null),
		array(Opcode::VECTOR,'e',0,1 << 5,array(Opcode::INT,null)),
		array(Opcode::BOOL,'f',1,1 << 5,null),
		array(Opcode::OBJECT,'g',0,1 << 6,null)
	),$tl->fields);
	same(array('flags'=>'#','flags2'=>'#','a'=>'flags.0?int','b'=>'flags2.0?long','c'=>'flags.31?string','d'=>'flags2.31?true','e'=>'flags.5?Vector<int>','f'=>'flags2.5?Bool','g'=>'flags.6?Numbers'),$tl->params);
	same(array('a'=>null,'b'=>null,'c'=>null,'d'=>false,'e'=>null,'f'=>null,'g'=>null),$tl->defaults);
	same(array('a','b','c','d','e','f','g'),array_keys($tl->names));
	same(null,$tl->result);
	$draw = Schema::method('shape.draw');
	same(array('shape','fast'),$draw->order);
	same(array(Opcode::BOOL,null),$draw->result);
	same('Bool',$draw->type);
	same(array('pQInnerData','p_q_inner_data','P_Q_inner_data'),array(Schema::id(0x204)->name,Schema::id(0x204)->predicate,Schema::id(0x204)->type));
	same(array(Opcode::BAREVECTOR,'points',0xff,0,array(Opcode::BARE,0x2a)),Schema::constructor('shape.path')->fields[0]);
	same(array('Tak\\Liveproto\\Tl\\Types\\Shape\\Path','Tak\\Liveproto\\Tl\\Functions\\Shape\\Draw','Tak\\Liveproto\\Tl\\Types\\Other\\PQInnerData','Tak\\Liveproto\\Tl\\Functions\\Other\\Echo'),array(Schema::constructor('shape.path')->class(),$draw->class(),Schema::id(0x204)->class(),Schema::method('echo')->class()));
});

test('schema : names every combinator like the generated classes',function() : void {
	Suite::schema();
	foreach(Schema::all() as $tl):
		same(Combinator::alias($tl->predicate,$tl->function),$tl->name);
		$split = explode(chr(92),$tl->class());
		same(6,count($split));
		same($tl->name,$split[4] === 'Other' ? lcfirst($split[5]) : lcfirst($split[4]).chr(46).lcfirst($split[5]));
	endforeach;
	same('Tak\\Liveproto\\Tl\\Functions\\Messages\\SendMessage',Schema::method('messages.sendMessage')->class());
	same('Tak\\Liveproto\\Tl\\Types\\Other\\TrueObject',Schema::constructor('trueObject')->class());
	same('Tak\\Liveproto\\Tl\\Types\\Other\\PQInnerDataDc',Schema::constructor('pQInnerDataDc')->class());
});

test('schema : creates generic objects without generated classes',function() : void {
	Suite::schema();
	$peer = Schema::create('inputPeerUser',array('user_id'=>5,'access_hash'=>6));
	truthy($peer instanceof TLObject);
	same(array('inputPeerUser','InputPeer',5),array($peer->getClass(),$peer->getType(),$peer->user_id));
	same(Schema::constructor('inputPeerUser'),$peer->getDescriptor());
	truthy(Schema::method('messages.sendMessage')->create() instanceof TLObject);
	same(TLObject::class,get_class(Schema::id(0xdde8a54c)->create()));
});

?>