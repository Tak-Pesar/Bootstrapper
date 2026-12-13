<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Compiler\Combinator;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\Descriptor;

use Tak\Liveproto\Tl\TLObject;

use Tak\Liveproto\Tl\Opcode;

test('schema : reads layers and the fingerprint from the header',function() : void {
	$path = Suite::schema();
	preg_match('~^// LAYER (\d+)~m',Suite::contents()['api.tl'],$api);
	preg_match('~^// LAYER (\d+)~m',Suite::contents()['secret.tl'],$secret);
	same(intval($api[1]),Schema::layer());
	same(intval($secret[1]),Schema::layer(true));
	same(bin2hex(Schema::header(file_get_contents($path))['fingerprint']),Schema::fingerprint());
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
	same(null,$tl->defaults);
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
	),array_map(fn(array $field) : array => array_slice($field,0,5),$tl->fields));
	same(array('flags'=>'#','flags2'=>'#','a'=>'flags.0?int','b'=>'flags2.0?long','c'=>'flags.31?string','d'=>'flags2.31?true','e'=>'flags.5?Vector<int>','f'=>'flags2.5?Bool','g'=>'flags.6?Numbers'),$tl->params);
	same(array('a','b','c','d','e','f','g'),array_keys($tl->names));
	same(array('a'=>null,'b'=>null,'c'=>null,'d'=>false,'e'=>null,'f'=>null,'g'=>null),$tl->defaults());
	same($tl->defaults(),$tl->defaults);
	same(null,$tl->result);
	$draw = Schema::method('shape.draw');
	same(array('shape','fast'),$draw->order);
	same(array(Opcode::BOOL,null),$draw->result);
	same('Bool',$draw->type);
	same(array('pQInnerData','p_q_inner_data','P_Q_inner_data'),array(Schema::id(0x204)->name,Schema::id(0x204)->predicate,Schema::id(0x204)->type));
	same(array(Opcode::BAREVECTOR,'points',0xff,0,array(Opcode::BARE,0x2a)),array_slice(Schema::constructor('shape.path')->fields[0],0,5));
	same(array('id'=>0x203,'name'=>'options','type'=>'Options','function'=>false,'params'=>$tl->params),$tl->__debugInfo());
});

test('schema : names every combinator after its predicate',function() : void {
	Suite::schema();
	foreach(Schema::all() as $tl):
		same(Combinator::alias($tl->predicate,$tl->function),$tl->name);
		same(pack('V',$tl->id),$tl->header);
		same(array_keys($tl->names),array_values(array_diff(array_keys($tl->params),array_column(array_filter($tl->fields,fn(array $field) : bool => $field[0] === Opcode::FLAGS),1))));
		same(count($tl->names),count($tl->order));
	endforeach;
	same(array('messages.sendMessage','trueObject','pQInnerDataDc'),array(Schema::method('messages.sendMessage')->name,Schema::constructor('trueObject')->name,Schema::constructor('pQInnerDataDc')->name));
});

test('schema : shares the fields of every descriptor',function() : void {
	Suite::schema();
	$usage = memory_get_usage();
	$descriptors = iterator_to_array(Schema::all(),false);
	$usage = memory_get_usage() - $usage;
	truthy($usage < count($descriptors) * 1536,'The descriptors take '.intdiv($usage,count($descriptors)).' bytes each');
	$seen = array();
	$total = 0;
	foreach($descriptors as $tl):
		foreach($tl->fields as $field):
			$seen[$field[5]] ??= $field;
			same($seen[$field[5]],$field);
			$total++;
		endforeach;
	endforeach;
	truthy(count($seen) * 2 < $total,'Only '.($total - count($seen)).' of '.$total.' fields are shared');
	same(count($descriptors),Schema::loaded());
});

test('schema : drops the descriptors that were not used between two sweeps',function() : void {
	Suite::schema();
	same(0,Schema::loaded());
	$peer = Schema::id(0xdde8a54c);
	$send = Schema::method('messages.sendMessage');
	Schema::constructor('message');
	same(3,Schema::loaded());
	same(0,Schema::sweep());
	same(3,Schema::loaded());
	same($peer,Schema::id(0xdde8a54c));
	same($peer,Schema::constructor('inputPeerUser'));
	same(2,Schema::sweep());
	same(1,Schema::loaded());
	same($peer,Schema::id(0xdde8a54c));
	same(0,Schema::sweep());
	same(1,Schema::sweep());
	same(0,Schema::loaded());
	truthy($send !== Schema::method('messages.sendMessage'));
	same(array($send->id,$send->fields,$send->params,$send->type),array(Schema::method('messages.sendMessage')->id,Schema::method('messages.sendMessage')->fields,Schema::method('messages.sendMessage')->params,Schema::method('messages.sendMessage')->type));
	same(pack('VPP',0xdde8a54c,5,6),$peer->create(array('user_id'=>5,'access_hash'=>6))->read());
	iterator_to_array(Schema::all(),false);
	$usage = memory_get_usage();
	Schema::sweep();
	Schema::sweep();
	truthy($usage - memory_get_usage() > 1000000,'Two sweeps released only '.($usage - memory_get_usage()).' bytes');
});

test('schema : descriptors outlive a reload of their schema',function() : void {
	Suite::schema();
	$send = Schema::method('messages.sendMessage');
	$peer = Schema::create('inputPeerUser',array('user_id'=>5,'access_hash'=>6));
	Suite::schema();
	same(array('messages.sendMessage','Updates','messages.sendMessage',true),array($send->name,$send->type,$send->predicate,$send->function));
	Suite::schema('edge');
	same(array('messages.sendMessage',0xfef48f62,true,array('no_webpage','silent')),array($send->name,$send->id,$send->function,array_slice(array_keys($send->names),0,2)));
	same(pack('VPP',0xdde8a54c,5,6),$peer->read());
	same(null,Schema::method('messages.sendMessage'));
	throws(\LogicException::class,fn() : string => $send->type,'The schema of this descriptor is no longer loaded');
	throws(\LogicException::class,fn() : array => $send->params,'The schema of this descriptor is no longer loaded');
	Suite::schema();
	same(array('Updates','flags.5?true','InputPeer'),array($send->type,$send->params['silent'],$peer->getType()));
});

test('schema : creates generic objects',function() : void {
	Suite::schema();
	$peer = Schema::create('inputPeerUser',array('user_id'=>5,'access_hash'=>6));
	truthy($peer instanceof TLObject);
	same(array('inputPeerUser','InputPeer',5),array($peer->getClass(),$peer->getType(),$peer->user_id));
	same(Schema::constructor('inputPeerUser'),$peer->getDescriptor());
	truthy(Schema::method('messages.sendMessage')->create() instanceof TLObject);
	same(TLObject::class,get_class(Schema::id(0xdde8a54c)->create()));
});

?>