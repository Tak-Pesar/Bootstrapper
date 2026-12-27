<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Compiler\Lexer;

use Tak\Liveproto\Compiler\Parser;

use Tak\Liveproto\Compiler\SyntaxError;

use Tak\Liveproto\Compiler\Ast\Declaration;

use Tak\Liveproto\Compiler\Ast\Parameter;

function parse(string $content) : array {
	return Parser::fromString($content,'test.tl')->declarations;
}

test('parser : builds declarations with ids , parameters and results',function() : void {
	list($user,$send) = parse("user#3ff6ecb0 id:long first_name:string = User;\n---functions---\nmessages.send#0000002a peer:InputPeer text:string = Updates;");
	same('user',$user->name);
	same(0x3ff6ecb0,$user->id);
	same(false,$user->function);
	same('user#3ff6ecb0 id:long first_name:string = User;',$user->text);
	same(array('id','first_name'),array_map(fn(Parameter $parameter) : string => $parameter->name,$user->parameters));
	same(array('long','string'),array_map(fn(Parameter $parameter) : string => $parameter->type->name,$user->parameters));
	same('User',$user->result->name);
	same(null,$user->space());
	same('messages.send',$send->name);
	same(42,$send->id);
	same(true,$send->function);
	same('messages',$send->space());
	same(array(3,1),array($send->line,$send->column));
	same(array(3,24),array($send->parameters[0]->line,$send->parameters[0]->column));
});

test('parser : understands flags and optional parameters',function() : void {
	list($declaration) = parse('a#1 flags:# flags2:# x:flags.0?true y:flags2.31?Vector<long> z:flags.4?messages.Peer = A;');
	list($flags,$flags2,$x,$y,$z) = $declaration->parameters;
	truthy($flags->type->isNat() and $flags2->type->isNat());
	same(array('flags',0,'true','flags.0?true'),array($x->flag,$x->bit,$x->type->name,$x->text));
	same(array('flags2',31,'Vector','flags2.31?Vector<long>'),array($y->flag,$y->bit,$y->type->name,$y->text));
	same('long',$y->type->arguments[0]->name);
	same(array('flags',4,'messages.Peer','messages'),array($z->flag,$z->bit,$z->type->name,$z->type->space()));
	same(null,$flags->flag);
});

test('parser : understands generics , vectors and modifiers',function() : void {
	list($invoke,$nested,$bare) = parse("---functions---\ninvokeAfterMsg#cb9f372d {X:Type} msg_id:long query:!X = X;\n---types---\nb#2 v:Vector<Vector<%Point>> w:vector<point> = B;\nc#3 p:%Point q:(Vector Point) r:%(Vector point) = Maybe Point;");
	same(array('X'),array_keys($invoke->variables));
	same('Type',$invoke->variables['X']->name);
	truthy($invoke->parameters[1]->type->bang);
	same('X',$invoke->parameters[1]->type->name);
	same('!X',$invoke->parameters[1]->text);
	same('X',$invoke->result->name);
	$inner = $nested->parameters[0]->type->arguments[0];
	same(array('Vector','Point',true),array($inner->name,$inner->arguments[0]->name,$inner->arguments[0]->bare));
	truthy($nested->parameters[1]->type->isBare());
	truthy($nested->parameters[1]->type->arguments[0]->isBare());
	same(false,$nested->parameters[0]->type->isBare());
	truthy($bare->parameters[0]->type->bare);
	same(array('Vector','Point'),array($bare->parameters[1]->type->name,$bare->parameters[1]->type->arguments[0]->name));
	truthy($bare->parameters[2]->type->bare);
	same(array('Maybe','Point'),array($bare->result->name,$bare->result->arguments[0]->name));
	same('Maybe Point',$bare->result->text);
});

test('parser : understands builtin declarations',function() : void {
	list($int,$vector,$int128,$named) = parse("int ? = Int;\nvector {t:Type} # [ t ] = Vector t;\nint128 4*[ int ] = Int128;\ntuple#9 count:# items:count*[ a:int b:long ] = Tuple;");
	same(null,$int->id);
	truthy($int->parameters[0]->native);
	same(false,$int->isPlain());
	same(array('t'),array_keys($vector->variables));
	truthy($vector->parameters[0]->type->isNat());
	same(array(null,'[ t ]'),array($vector->parameters[1]->name,$vector->parameters[1]->text));
	same('t',$vector->parameters[1]->group[0]->type->name);
	same(array('Vector','t'),array($vector->result->name,$vector->result->arguments[0]->name));
	same(array('4','int'),array($int128->parameters[0]->multiplier,$int128->parameters[0]->group[0]->type->name));
	same(array('items','count',2),array($named->parameters[1]->name,$named->parameters[1]->multiplier,count($named->parameters[1]->group)));
	same(false,$named->isPlain());
});

test('parser : tracks sections , layers and the layer pragma',function() : void {
	$document = Parser::fromString("// some note\n// LAYER 144\n===8===\na#1 = A;\n===17===\na#2 x:int = A;\n---functions---\nf#3 = A;\n---types---\nb#4 = B;",'secret.tl');
	same(144,$document->layer);
	same('secret.tl',$document->source);
	same(array(8,17,17,17),array_map(fn(Declaration $declaration) : ? int => $declaration->layer,$document->declarations));
	same(array(false,false,true,false),array_map(fn(Declaration $declaration) : bool => $declaration->function,$document->declarations));
	same(null,Parser::fromString('a#1 = A;')->layer);
	same(array(),Parser::fromString("// nothing here\n\n")->declarations);
});

test('parser : keeps declarations that span several lines',function() : void {
	list($declaration,$next) = parse("a#1 x:int\n\ty:long // trailing note\n\t= A;\nb#2 = B;");
	same(2,count($declaration->parameters));
	same("a#1 x:int\n\ty:long // trailing note\n\t= A;",$declaration->text);
	same(4,$next->line);
});

test('parser : parses single types for the facade',function() : void {
	$parameter = new Parser(new Lexer('flags2.7?Vector<InputPeer>','type'))->conditional();
	same(array('flags2',7,'Vector','InputPeer'),array($parameter->flag,$parameter->bit,$parameter->type->name,$parameter->type->arguments[0]->name));
	same('Vector<contacts.Link>',new Parser(new Lexer('Vector<contacts.Link>','type'))->single()->text);
	throws(SyntaxError::class,fn() : object => new Parser(new Lexer('Vector<int> extra','type'))->single(),'expected end of type');
});

test('parser : reports syntax errors with a location',function() : void {
	$error = throws(SyntaxError::class,fn() : array => parse("ok#1 = Ok;\nbroken#2 x:int y: = Broken;"),'Unexpected `=` , expected a type in test.tl on line 2 , column 19');
	same(array(2,19),array($error->row,$error->column));
	same('broken#2 x:int y: = Broken;'.chr(10).str_repeat(chr(32),18).chr(94),$error->excerpt);
	throws(SyntaxError::class,fn() : array => parse('a#1 x:int = A'),'expected `;`');
	throws(SyntaxError::class,fn() : array => parse('a#1 x: = A;'),'expected a type');
	throws(SyntaxError::class,fn() : array => parse('a#1 x:Vector<int = A;'),'expected `>`');
	throws(SyntaxError::class,fn() : array => parse('a#1 x:flags.1 int = A;'),'expected `?` after the flag bit');
	throws(SyntaxError::class,fn() : array => parse('a#1 {X Type} = A;'),'expected `:`');
	throws(SyntaxError::class,fn() : array => parse('a#1 {X:Type = A;'),'expected `}`');
	throws(SyntaxError::class,fn() : array => parse('a#1 x:a.b.c = A;'),'Nested namespaces are not supported');
	throws(SyntaxError::class,fn() : array => parse('a#1 = ;'),'expected a type name');
	throws(SyntaxError::class,fn() : array => parse('#1 = A;'),'expected a declaration name');
	throws(SyntaxError::class,fn() : array => parse("---things---\na#1 = A;"),'Unknown section `things`');
	throws(SyntaxError::class,fn() : array => parse('a#1 x:int , y:int = A;'),'expected a parameter or `=`');
	throws(SyntaxError::class,fn() : array => parse('a#1 x:[ int = A;'),'Unexpected `=` , expected a parameter or `]`');
	throws(SyntaxError::class,fn() : array => parse('a#1 [ int'),'Unexpected end of file , expected a parameter or `]`');
	throws(SyntaxError::class,fn() : array => parse('a#1 x:int'),'Unexpected end of file , expected a parameter or `=`');
	throws(SyntaxError::class,fn() : array => parse("a#1 = A\n---functions---"),'Unexpected section , expected a type');
});

test('parser : accepts the builtin marker only as a whole body',function() : void {
	list($int) = parse('int ? = Int;');
	same(array(1,true,null,null,'?'),array(count($int->parameters),$int->parameters[0]->native,$int->parameters[0]->name,$int->parameters[0]->type,$int->parameters[0]->text));
	throws(SyntaxError::class,fn() : array => parse('a#1 flags:# x:flags?int = A;'),'Unexpected `?` , expected a parameter or `=` in test.tl on line 1 , column 20');
	throws(SyntaxError::class,fn() : array => parse('a#1 x:int ? = A;'),'Unexpected `?` , expected a parameter or `=`');
	throws(SyntaxError::class,fn() : array => parse('int ? x:int = Int;'),'Unexpected identifier `x` , expected `=` after the builtin marker');
	throws(SyntaxError::class,fn() : array => parse('int ? ? = Int;'),'Unexpected `?` , expected `=` after the builtin marker');
	throws(SyntaxError::class,fn() : array => parse('int ? {t:Type} = Int;'),'expected `=` after the builtin marker');
	throws(SyntaxError::class,fn() : array => parse('a#1 [ ? ] = A;'),'Unexpected `?` , expected a parameter or `]`');
});

test('parser : rejects repeated type variables',function() : void {
	same(array('X','Y','Z'),array_keys(current(parse("---functions---\nf#1 {X Y:Type} {Z:Type} x:!X y:!Y = Z;"))->variables));
	$error = throws(SyntaxError::class,fn() : array => parse("---functions---\nf#1 {X:Type} {X:Type} x:!X = X;"),'Duplicate type variable `X` in test.tl on line 2 , column 15');
	same(array(2,15),array($error->row,$error->column));
	throws(SyntaxError::class,fn() : array => parse("---functions---\nf#1 {X X:Type} x:!X = X;"),'Duplicate type variable `X` in test.tl on line 2 , column 8');
});

test('parser : formats declarations independently of their source',function() : void {
	list($a,$b,$c,$d,$e) = parse("a#0000002A   x : int\n\ty:flags.3?Vector< messages.Peer > /* note */ z:%(Vector  point) = A ;\nvector {t:Type} # [ t ] = Vector t;\nint128 4*[ int ] = Int128;\ntuple#9 count:# items:count*[ a:int b:[ long ] ] = Tuple;\nint ? = Int;");
	same('a#2a x:int y:flags.3?Vector<messages.Peer> z:%Vector<point> = A;',$a->format());
	same('vector {t:Type} # [ t ] = Vector<t>;',$b->format());
	same('int128 4*[ int ] = Int128;',$c->format());
	same('tuple#9 count:# items:count*[ a:int b:[ long ] ] = Tuple;',$d->format());
	same('int ? = Int;',$e->format());
	same(array('x:int','int','y:flags.3?Vector<messages.Peer>','flags.3?Vector<messages.Peer>','%Vector<point>'),array($a->parameters[0]->format(),$a->parameters[0]->format(false),$a->parameters[1]->format(),$a->parameters[1]->format(false),$a->parameters[2]->type->format()));
	same(array('items:count*[ a:int b:[ long ] ]','count*[ a:int b:[ long ] ]'),array($d->parameters[1]->format(),$d->parameters[1]->format(false)));
	same('f#ff {X:Type} {Y:Type} q:!X = Maybe<X,Y>;',current(parse("---functions---\nf#ff {X Y:Type} q:!X = Maybe X Y;"))->format());
	foreach(Suite::contents() + Suite::contents('edge') as $source => $content):
		foreach(Parser::fromString($content,$source)->declarations as $declaration):
			$text = preg_replace('~\s+~',chr(32),preg_replace('~//[^\n]*|/\*.*?\*/~s',chr(32),$declaration->text));
			$text = preg_replace_callback('~^([\w.]+)#([0-9a-fA-F]+)~',fn(array $match) : string => $match[1].chr(35).dechex(intval(hexdec($match[2]))),$text);
			same(str_replace('= Vector t;','= Vector<t>;',$text),$declaration->format(),'The declaration '.$declaration->name.' of '.$source.' is formatted differently');
			$again = current(Parser::fromString($declaration->format(),$source)->declarations);
			same($declaration->format(),$again->format());
			same(array($declaration->name,$declaration->id,array_keys($declaration->variables),count($declaration->parameters),$declaration->isPlain()),array($again->name,$again->id,array_keys($again->variables),count($again->parameters),$again->isPlain()));
		endforeach;
	endforeach;
});

test('parser : parses the real schemas',function() : void {
	$expected = array('api.tl'=>array(1500,500,null),'mtproto.tl'=>array(30,5,null),'secret.tl'=>array(60,0,8));
	foreach(Suite::contents() as $source => $content):
		$document = Parser::fromString($content,$source);
		$plain = array_filter($document->declarations,fn(Declaration $declaration) : bool => $declaration->isPlain());
		$functions = array_filter($plain,fn(Declaration $declaration) : bool => $declaration->function);
		truthy(count($plain) - count($functions) >= $expected[$source][0],'Too few constructors in '.$source);
		truthy(count($functions) >= $expected[$source][1],'Too few functions in '.$source);
		truthy($source === 'mtproto.tl' or $document->layer > 0,'The layer of '.$source.' was not detected');
		foreach($plain as $declaration):
			truthy(is_null($declaration->id) === false,'The declaration '.$declaration->name.' has no id');
			truthy(str_ends_with($declaration->text,chr(59)) and str_starts_with($declaration->text,$declaration->name));
			truthy(is_null($expected[$source][2]) or $declaration->layer >= $expected[$source][2],'The declaration '.$declaration->name.' has no layer');
		endforeach;
	endforeach;
});

?>