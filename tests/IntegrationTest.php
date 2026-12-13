<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Parser\Tl;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\TLObject;

use Tak\Liveproto\Tl\All;

use Tak\Liveproto\Tl\MTRequest;

use Tak\Liveproto\Utils\Binary;

use Tak\Liveproto\Utils\Instance;

function reader(string $data) : Binary {
	$reader = new Binary();
	$reader->write($data);
	return $reader;
}

function message() : Instance {
	return Schema::create('message',array('id'=>9,'peer_id'=>Schema::create('peerUser',array('user_id'=>5)),'from_id'=>Schema::create('peerUser',array('user_id'=>6)),'message'=>'hello','date'=>7,'out'=>true,'entities'=>array(Schema::create('messageEntityBold',array('offset'=>0,'length'=>5)))));
}

test('integration : the binary reader returns generic objects',function() : void {
	Suite::modern() || skip('the installed LiveProto still reads generated classes');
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

test('integration : the binary reader still returns generated classes on the bridge',function() : void {
	Suite::modern() || skip('the installed LiveProto still reads generated classes');
	Legacy::folder();
	Suite::schema();
	$data = message()->read();
	Suite::schema('real',Schema::CLASSES);
	$object = reader($data)->readObject();
	same(array('Tak\\Liveproto\\Tl\\Types\\Other\\Message','Tak\\Liveproto\\Tl\\Types\\Other\\PeerUser','message'),array(get_class($object),get_class($object->peer_id),$object->getClass()));
	same($data,$object->read());
	same('Tak\\Liveproto\\Tl\\Types\\Other\\InputPeerUser',get_class(Schema::create('inputPeerUser')));
	same('Tak\\Liveproto\\Tl\\Types\\Other\\InputPeerUser',get_class(All::getConstructor(0xdde8a54c)));
	same('Tak\\Liveproto\\Tl\\Functions\\Messages\\SendMessage',get_class(new MTRequest('messages.sendMessage')->tl));
	truthy(Instance::is($object,'message') and Instance::is($object->peer_id,'peerChat','peerUser') and $object->peer_id instanceof \Tak\Liveproto\Tl\Types\Other\PeerUser);
	Suite::schema();
});

test('integration : constructors resolve through the schema',function() : void {
	Suite::modern() || skip('the installed LiveProto still reads generated classes');
	Suite::schema();
	same(array('inputPeerUser','messages.sendMessage'),array(All::getConstructor(0xdde8a54c)->getClass(),All::getConstructor(0xfef48f62)->getClass()));
	truthy(All::getConstructor(0xdde8a54c) instanceof TLObject);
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
	Suite::modern() || skip('the installed LiveProto still reads generated classes');
	Suite::schema();
	$names = array('messages.sendMessage'=>'messages.sendMessage','functions.auth.bindTempAuthKey'=>'auth.bindTempAuthKey','functions.getFutureSalts'=>'getFutureSalts','types.msgsAck'=>'msgsAck','types.other.msgsAck'=>'msgsAck','cores.msgsAck'=>'msgsAck','Functions.Messages.GetMessages'=>'messages.getMessages','ping'=>'ping','other.ping'=>'ping','inputPeerSelf'=>'inputPeerSelf','types.updates.state'=>'updates.state','functions.updates.getState'=>'updates.getState');
	foreach($names as $name => $expected):
		$request = new MTRequest($name);
		same($expected,$request->tl->getClass(),'The request '.$name.' resolved to another constructor');
		same(str_starts_with(strtolower($name),'functions.') or in_array($name,array('messages.sendMessage','ping','other.ping'),true),$request->tl->getDescriptor()->function);
	endforeach;
	throws(\LogicException::class,fn() : object => new MTRequest('nope.nothing'),'The tl you requested was not found');
	throws(\LogicException::class,fn() : object => new MTRequest('types.messages.sendMessage'),'The tl you requested was not found');
	$request = new MTRequest('types.msgsAck',contentRelated : false);
	same($request,$request->withParameters(msg_ids : array(1,2,3)));
	same(pack('VVVPPP',0x62d6b459,0x1cb5c415,3,1,2,3),$request->getBinary()->read());
	same(array('msgsAck',array(1,2,3)),array($request->getConstructor()->getClass(),$request->tl->msg_ids));
	$salts = new MTRequest('functions.getFutureSalts')->withParameters(num : 32);
	same(pack('VV',0xb921bd04,32),$salts->getBinary()->read());
	same(array('getFutureSalts','FutureSalts'),array($salts->getConstructor()->getClass(),Tl::parseReturn($salts->getConstructor())));
	same(array('is_flag'=>false,'flag_number'=>0,'flag_index'=>-1,'flag_indicator'=>false,'is_vector'=>true,'type'=>'int'),Tl::parseType(Tl::parseReturn(new MTRequest('contacts.getContactIDs')->tl)));
	same(array('return'=>'Vector<int>','param'=>array('hash'=>'long')),Tl::parseDocComment(new MTRequest('contacts.getContactIDs')->tl));
	same(array('from_peer'=>'inputpeer','id'=>'Vector<int>','random_id'=>'Vector<long>','to_peer'=>'inputpeer'),array_slice(Tl::parseParam(new MTRequest('messages.forwardMessages')->tl),0,4));
});

?>