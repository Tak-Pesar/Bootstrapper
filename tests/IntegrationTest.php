<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Parser\Tl;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\TLObject;

use Tak\Liveproto\Tl\MTRequest;

use Tak\Liveproto\Utils\Binary;

use Tak\Liveproto\Utils\Instance;

use Tak\Liveproto\Utils\Memory;

function reader(string $data) : Binary {
	$reader = new Binary();
	$reader->write($data);
	return $reader;
}

function message() : Instance {
	return Schema::create('message',array('id'=>9,'peer_id'=>Schema::create('peerUser',array('user_id'=>5)),'from_id'=>Schema::create('peerUser',array('user_id'=>6)),'message'=>'hello','date'=>7,'out'=>true,'entities'=>array(Schema::create('messageEntityBold',array('offset'=>0,'length'=>5)))));
}

test('integration : the binary reader returns generic objects',function() : void {
	runtime();
	Suite::schema();
	$message = message();
	$peer = Schema::create('inputPeerUser',array('user_id'=>5,'access_hash'=>-6));
	$reader = reader($message->read().$peer->read().$message->read());
	$first = $reader->readObject();
	truthy($first instanceof TLObject);
	same(array('message','peerUser',5,'hello',true,false,'messageEntityBold'),array($first->getClass(),$first->peer_id->getClass(),$first->peer_id->user_id,$first->message,$first->out,$first->silent,$first->entities[0]->getClass()));
	same(strlen($message->read()),$reader->tellPosition());
	same(array('inputPeerUser',-6),array($reader->readObject()->getClass(),$peer->access_hash));
	same($message->read(),$reader->readObject()->read());
	same($reader->tellLength(),$reader->tellPosition());
	same('message',strval(reader($message->read())));
	$fields = reader(substr($peer->read(),4))->readFields(Schema::constructor('inputPeerUser'));
	same(array('_'=>'inputPeerUser','user_id'=>5,'access_hash'=>-6),$fields->toArray());
	truthy(is_callable(reader(pack('V',0x997275b5))->readObject()->bool) and is_callable(reader(pack('VV',0x1cb5c415,0))->readObject()->vector));
	throws(\Exception::class,fn() : object => reader(pack('V',0x12345678))->readObject(),'Constructor 12345678 not found');
});

test('integration : constructors resolve through the schema',function() : void {
	runtime();
	Suite::schema();
	same(array('inputPeerUser','messages.sendMessage'),array(Schema::id(0xdde8a54c)->create()->getClass(),Schema::id(0xfef48f62)->create()->getClass()));
	$message = message();
	truthy(Instance::is($message,'message') and Instance::is($message,'messageEmpty','message') and Instance::is($message->peer_id,'peerUser'));
	truthy(Instance::is($message,'messageEmpty') === false and Instance::is($message) === false and Instance::is(null,'message') === false and Instance::is('message','message') === false and Instance::is(array(),'message') === false);
	$short = Schema::create('updateShortMessage',array('id'=>5,'user_id'=>9,'message'=>'hi','pts'=>1,'pts_count'=>1,'date'=>7,'out'=>true));
	$short->peer_id = Schema::create('peerUser',array('user_id'=>9));
	$cloned = $short->clone(Schema::create('message'),true);
	same(array('message',5,'hi',true,'peerUser',9),array($cloned->getClass(),$cloned->id,$cloned->message,$cloned->out,$cloned->peer_id->getClass(),$cloned->peer_id->user_id));
	same(false,isset($cloned->pts));
	$response = Schema::constructor('peerUser')->create()->response(reader(pack('P',77)));
	same(array('peerUser',77),array($response->getClass(),$response->user_id));
	$result = Schema::method('users.getFullUser')->create()->response(reader(Schema::create('peerUser',array('user_id'=>3))->read()));
	same(array('users.getFullUser','peerUser',3),array($result->getClass(),$result->result->getClass(),$result->result->user_id));
	$invoked = Schema::create('peerUser')(reader : reader(pack('P',78)));
	same(78,$invoked->user_id);
});

test('integration : requests resolve their constructors by name',function() : void {
	runtime();
	Suite::schema();
	$names = array('messages.sendMessage'=>'messages.sendMessage','functions.auth.bindTempAuthKey'=>'auth.bindTempAuthKey','functions.getFutureSalts'=>'getFutureSalts','types.msgsAck'=>'msgsAck','Functions.Messages.GetMessages'=>'messages.getMessages','ping'=>'ping','inputPeerSelf'=>'inputPeerSelf','types.updates.state'=>'updates.state','functions.updates.getState'=>'updates.getState');
	foreach($names as $name => $expected):
		$request = new MTRequest($name);
		same($expected,$request->tl->getClass(),'The request '.$name.' resolved to another constructor');
		same(str_starts_with(strtolower($name),'functions.') or in_array($name,array('messages.sendMessage','ping'),true),$request->tl->getDescriptor()->function);
	endforeach;
	throws(\LogicException::class,fn() : object => new MTRequest('nope.nothing'),'The tl you requested was not found');
	throws(\LogicException::class,fn() : object => new MTRequest('cores.msgsAck'),'The tl you requested was not found');
	throws(\LogicException::class,fn() : object => new MTRequest('other.ping'),'The tl you requested was not found');
	throws(\LogicException::class,fn() : object => new MTRequest('types.messages.sendMessage'),'The tl you requested was not found');
	$request = new MTRequest('types.msgsAck',contentRelated : false);
	same($request,$request->withParameters(msg_ids : array(1,2,3)));
	same(pack('VVVPPP',0x62d6b459,0x1cb5c415,3,1,2,3),$request->getBinary()->read());
	same(array('msgsAck',array(1,2,3)),array($request->getConstructor()->getClass(),$request->tl->msg_ids));
	$salts = new MTRequest('functions.getFutureSalts')->withParameters(num : 32);
	same(pack('VV',0xb921bd04,32),$salts->getBinary()->read());
	same(array('getFutureSalts','FutureSalts'),array($salts->getConstructor()->getClass(),$salts->getConstructor()->getType()));
	same(array('is_flag'=>false,'flag_number'=>0,'flag_index'=>-1,'flag_indicator'=>false,'is_vector'=>true,'type'=>'int'),Tl::parseType(new MTRequest('contacts.getContactIDs')->tl->getType()));
});

test('integration : the memory cleanup releases cycles and unused descriptors',function() : void {
	runtime();
	Suite::schema();
	iterator_to_array(Schema::all(),false);
	Memory::cleanup(true);
	$peer = Schema::id(0xdde8a54c);
	$cycle = new \stdClass;
	$cycle->self = $cycle;
	$cycle->data = str_repeat(chr(0),1 << 20);
	$reference = \WeakReference::create($cycle);
	unset($cycle);
	truthy(is_null($reference->get()) === false);
	truthy(Memory::cleanup(true) > 2000000);
	same(null,$reference->get());
	same(1,Schema::loaded());
	same($peer,Schema::id(0xdde8a54c));
	truthy(Memory::cleanup() < 1 << 20);
	same(1,Schema::loaded());
});

?>