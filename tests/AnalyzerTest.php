<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Compiler\Analyzer;

use Tak\Liveproto\Compiler\Parser;

use Tak\Liveproto\Compiler\Program;

use Tak\Liveproto\Compiler\Combinator;

use Tak\Liveproto\Compiler\Field;

use Tak\Liveproto\Compiler\SemanticError;

use Tak\Liveproto\Tl\Opcode;

function analyze(string ...$contents) : Program {
	return Analyzer::check(...array_map(fn(string $content,int $index) : object => Parser::fromString($content,'test'.$index.'.tl'),$contents,array_keys($contents)));
}

function problems(string ...$contents) : array {
	return throws(SemanticError::class,fn() : Program => analyze(...$contents))->problems;
}

function combinator(Program $program,string $name,bool $function = false) : Combinator {
	return array_find($program->combinators,fn(Combinator $combinator) : bool => $combinator->name === $name and $combinator->function === $function) ?? throw new Failed('The combinator '.$name.' was not found');
}

test('analyzer : computes constructor ids like telegram does',function() : void {
	$known = array(
		'boolTrue = Bool;'=>0x997275b5,
		'inputPeerUser user_id:long access_hash:long = InputPeer;'=>0xdde8a54c,
		'peerUser user_id:long = Peer;'=>0x59511722,
		'messageEntityBold offset:int length:int = MessageEntity;'=>0xbd610bc9,
		'inputMediaPhoto flags:# spoiler:flags.1?true id:InputPhoto ttl_seconds:flags.0?int = InputMedia;'=>0xb3ba0635,
		'resPQ nonce:int128 server_nonce:int128 pq:bytes server_public_key_fingerprints:Vector<long> = ResPQ;'=>0x05162463,
		'vector {t:Type} # [ t ] = Vector t;'=>0x1cb5c415
	);
	foreach($known as $text => $id):
		same($id,Analyzer::crc(current(Parser::fromString($text)->declarations)),'The id of '.strtok($text,chr(32)).' is wrong');
	endforeach;
	same(0xbd610bc9,combinator(analyze('messageEntityBold offset:int length:int = MessageEntity;'),'messageEntityBold')->id);
	same(0x2a,combinator(analyze('messageEntityBold#2a offset:int length:int = MessageEntity;'),'messageEntityBold')->id);
	$matched = 0;
	$total = 0;
	foreach(Suite::contents() as $source => $content):
		foreach(Parser::fromString($content,$source)->declarations as $declaration):
			if($declaration->isPlain()):
				$matched += intval(Analyzer::crc($declaration) === $declaration->id);
				$total++;
			endif;
		endforeach;
	endforeach;
	truthy($matched / $total > 0.95,'Only '.$matched.' of '.$total.' ids match their declarations');
});

test('analyzer : resolves fields into operation codes',function() : void {
	$program = Suite::program('edge');
	$codes = fn(string $name,bool $function = false) : array => array_combine(array_map(fn(Field $field) : string => $field->name,combinator($program,$name,$function)->fields),array_map(fn(Field $field) : array => array($field->code,$field->slot,$field->bit),combinator($program,$name,$function)->fields));
	same(array(
		'a'=>array(array(Opcode::INT,null),null,null),
		'b'=>array(array(Opcode::LONG,null),null,null),
		'c'=>array(array(Opcode::DOUBLE,null),null,null),
		'd'=>array(array(Opcode::INT128,null),null,null),
		'e'=>array(array(Opcode::INT256,null),null,null),
		'f'=>array(array(Opcode::INT512,null),null,null),
		'g'=>array(array(Opcode::BYTES,null),null,null),
		'h'=>array(array(Opcode::BYTES,null),null,null),
		'i'=>array(array(Opcode::BOOL,null),null,null)
	),$codes('numbers'));
	same(array(
		'flags'=>array(array(Opcode::FLAGS,0),null,null),
		'flags2'=>array(array(Opcode::FLAGS,1),null,null),
		'a'=>array(array(Opcode::INT,null),0,0),
		'b'=>array(array(Opcode::LONG,null),1,0),
		'c'=>array(array(Opcode::BYTES,null),0,31),
		'd'=>array(array(Opcode::TRUE,null),1,31),
		'e'=>array(array(Opcode::VECTOR,array(Opcode::INT,null)),0,5),
		'f'=>array(array(Opcode::BOOL,null),1,5),
		'g'=>array(array(Opcode::OBJECT,null),0,6)
	),$codes('options'));
	same(array(
		'points'=>array(array(Opcode::BAREVECTOR,array(Opcode::BARE,0x2a)),null,null),
		'sizes'=>array(array(Opcode::BAREVECTOR,array(Opcode::BARE,0x2b)),null,null),
		'closed'=>array(array(Opcode::BOOL,null),null,null)
	),$codes('shape.path'));
	same(array(Opcode::VECTOR,array(Opcode::VECTOR,array(Opcode::OBJECT,null))),$codes('shape.polygon')['holes'][0]);
	same(array(Opcode::BARE,0x2a),$codes('shape.group')['origin'][0]);
	same(array(Opcode::OBJECT,null),$codes('invokeWithShape',true)['query'][0]);
	same(array(Opcode::OBJECT,null),combinator($program,'invokeWithShape',true)->result);
	same(array(Opcode::BOOL,null),combinator($program,'shape.draw',true)->result);
	same(array(Opcode::VECTOR,array(Opcode::OBJECT,null)),combinator($program,'shape.list',true)->result);
	same(array(Opcode::VECTOR,array(Opcode::INT,null)),combinator($program,'shape.count',true)->result);
	same(null,combinator($program,'point')->result);
});

test('analyzer : keeps names , layers and sources of the combinators',function() : void {
	$program = Suite::program('edge');
	same(array(array('edge.tl',7)),$program->sources);
	same(array('pQInnerData','p_q_inner_data','P_Q_inner_data'),array(combinator($program,'pQInnerData')->name,combinator($program,'pQInnerData')->predicate,combinator($program,'pQInnerData')->type));
	same('trueObject',combinator($program,'trueObject')->name);
	same(array(1,2),array_values(array_map(fn(Combinator $combinator) : int => $combinator->layer,array_filter($program->combinators,fn(Combinator $combinator) : bool => $combinator->name === 'versioned'))));
	same(array('shape.draw','shape.Shape'),array(combinator($program,'shape.draw',true)->name,combinator($program,'shape.circle')->type));
	same(Analyzer::crc(combinator($program,'pointNamed')->declaration),combinator($program,'pointNamed')->id);
	same(array('messages.sendMessage','auth.exportedAuthorization','errorObject','vectorObject','nullObject','error'),array(Combinator::alias('messages.sendMessage',true),Combinator::alias('auth.exportedAuthorization',false),Combinator::alias('error',false),Combinator::alias('vector',false),Combinator::alias('null',false),Combinator::alias('error',true)));
});

test('analyzer : rejects duplicate identifiers',function() : void {
	same(array('Duplicate constructor `a` , first declared on line 1 in test0.tl on line 2 , column 1'),problems("a#1 = A;\na#2 x:int = A;"));
	same(array('Duplicate constructor id `#1` for `b` , already used by `a` on line 1 in test0.tl on line 2 , column 1'),problems("a#1 = A;\nb#1 = A;"));
	same(array('Duplicate function `f` , first declared on line 3 in test0.tl on line 4 , column 1'),problems("a#1 = A;\n---functions---\nf#2 = A;\nf#3 = A;"));
	same(array('Duplicate constructor `p_q` , first declared on line 1 in test0.tl on line 2 , column 1'),problems("pQ#1 = A;\np_q#2 = A;"));
	same(array('Duplicate parameter `x` in `a` in test0.tl on line 1 , column 11'),problems('a#1 x:int x:long = A;'));
	same(4,count(analyze("===1===\na#1 = A;\n===2===\na#2 = A;\n---functions---\na#3 = A;",'a#1 = A;')->combinators));
});

test('analyzer : rejects invalid flag references',function() : void {
	same(array('Parameter `x` of `a` refers to undefined flags field `flags` in test0.tl on line 1 , column 5'),problems('a#1 x:flags.0?int = A;'));
	same(array('Parameter `x` of `a` refers to `flags` which is not a flags field declared before it in test0.tl on line 1 , column 5'),problems('a#1 x:flags.0?int flags:# = A;'));
	same(array('Parameter `x` of `a` refers to `y` which is not a flags field declared before it in test0.tl on line 1 , column 11'),problems('a#1 y:int x:y.0?int = A;'));
	same(array('Flag bit 32 of parameter `x` in `a` is out of range , expected 0 to 31 in test0.tl on line 1 , column 13'),problems('a#1 flags:# x:flags.32?int = A;'));
	same(array('Flags field `more` of `a` can not be conditional in test0.tl on line 1 , column 13'),problems('a#1 flags:# more:flags.0?# = A;'));
	same(array('Parameter `x` of `a` has type `true` which must be conditional in test0.tl on line 1 , column 5'),problems('a#1 x:true = A;'));
	same(2,count(analyze('a#1 flags:# x:flags.0?true y:flags.31?int z:flags.0?int = A;')->combinators[0]->fields) - 2);
});

test('analyzer : rejects unresolved and misused types',function() : void {
	same(array('Unresolved type `Missing` in `a` in test0.tl on line 1 , column 7'),problems('a#1 x:Missing = A;'));
	same(array('Unresolved type `Missing` in `a` in test0.tl on line 1 , column 14'),problems('a#1 x:Vector<Missing> = A;'));
	same(array('Unresolved type `Missing` in `f` in test0.tl on line 3 , column 7'),problems("a#1 = A;\n---functions---\nf#2 = Missing;"));
	same(array('Unresolved bare type `missing` in `a` in test0.tl on line 1 , column 7'),problems('a#1 x:missing = A;'));
	same(array('Unresolved bare type `%Missing` in `a` in test0.tl on line 1 , column 7'),problems('a#1 x:%Missing = A;'));
	same(array('Builtin type `Int` can not be used boxed in `a` in test1.tl on line 1 , column 7'),problems('int ? = Int;','a#1 x:Int = A;'));
	same(array('Type `B` has 2 constructors and can not be used bare in `a` in test0.tl on line 3 , column 7'),problems("b#2 = B;\nc#3 = B;\na#1 x:%B = A;"));
	same(array('Type `Vector` expects exactly one argument , 0 given in test0.tl on line 1 , column 7'),problems('a#1 x:Vector = A;'));
	same(array('Type `Vector` expects exactly one argument , 2 given in test0.tl on line 1 , column 7'),problems('a#1 x:Vector<int,long> = A;'));
	same(array('Type `A` does not accept arguments in test0.tl on line 1 , column 7'),problems('a#1 x:A<int> = A;'));
	same(array('Modifier `!` can only be applied to a type variable , `A` is not declared in `a` in test0.tl on line 1 , column 7'),problems('a#1 x:!A = A;'));
	same(array('Type variable `X` does not accept arguments in test0.tl on line 3 , column 16'),problems("a#1 = A;\n---functions---\nf#2 {X:Type} x:!X<int> = X;"));
	same(array('Type variable `X` of `f` must be declared as `X:Type` in test0.tl on line 3 , column 8'),problems("a#1 = A;\n---functions---\nf#2 {X:A} x:!X = X;"));
	same(array('Type `#` can only be used as a parameter type in test0.tl on line 1 , column 14'),problems('a#1 x:Vector<#> = A;'));
	same(1,count(analyze("space.a#1 x:Inner = space.A;\nspace.b#2 = space.Inner;\nc#3 x:space.Inner y:space.b = C;")->combinators) - 2);
	same(array('Unresolved type `Inner` in `c` in test0.tl on line 2 , column 7'),problems("space.b#2 = space.Inner;\nc#3 x:Inner = C;"));
});

test('analyzer : rejects malformed declarations',function() : void {
	same(array('Malformed declaration `a` , named and anonymous parameters can not be mixed in test0.tl on line 1 , column 1'),problems('a#1 x:int long = A;'));
	same(array('Malformed declaration `a` , named and anonymous parameters can not be mixed in test0.tl on line 1 , column 1'),problems('a#1 x:[ int ] = A;'));
	same(array('Constructor `a` must result in a boxed type , `a` given in test0.tl on line 1 , column 7'),problems('a#1 = a;'));
	same(array('Constructor `a` must result in a boxed type , `X` given in test0.tl on line 1 , column 16'),problems('a#1 {X:Type} = X;'));
	same(array('Constructor `a` must result in a boxed type , `Vector<int>` given in test0.tl on line 1 , column 7'),problems('a#1 = Vector<int>;'));
	$parameters = implode(chr(32),array_map(fn(int $index) : string => 'p'.$index.':int',range(1,256)));
	same(array('Declaration `a` has too many parameters in test0.tl on line 1 , column 1'),problems('a#1 '.$parameters.' = A;'));
});

test('analyzer : collects every problem before failing',function() : void {
	$error = throws(SemanticError::class,fn() : Program => analyze("a#1 x:Missing = A;\na#2 y:flags.1?int = A;\nb#1 z:true = B;"));
	same(5,count($error->problems));
	same(implode(chr(10),$error->problems),$error->getMessage());
	truthy(array_all($error->problems,fn(string $problem) : bool => boolval(preg_match('~ in test0\.tl on line \d+ , column \d+$~',$problem))));
});

test('analyzer : accepts the real schemas',function() : void {
	$program = Suite::program();
	same(array('api.tl','mtproto.tl','secret.tl'),array_map(fn(array $source) : string => $source[false],$program->sources));
	truthy($program->sources[0][true] > 200 and $program->sources[1][true] === 0 and $program->sources[2][true] > 100);
	truthy(count($program->combinators) > 2500);
	$send = combinator($program,'messages.sendMessage',true);
	same(array('flags','no_webpage','silent'),array_slice(array_map(fn(Field $field) : string => $field->name,$send->fields),0,3));
	same(array(Opcode::OBJECT,null),$send->result);
	same(array(Opcode::BAREVECTOR,array(Opcode::BARE,combinator($program,'futureSalt')->id)),combinator($program,'futureSalts')->fields[2]->code);
});

?>