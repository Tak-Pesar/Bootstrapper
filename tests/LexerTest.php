<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Compiler\Lexer;

use Tak\Liveproto\Compiler\Token;

use Tak\Liveproto\Compiler\TokenType;

use Tak\Liveproto\Compiler\SyntaxError;

function tokens(string $content) : array {
	$lexer = new Lexer($content,'test.tl');
	$tokens = array();
	do {
		$tokens []= $token = $lexer->next();
	} while($token->type !== TokenType::END);
	return $tokens;
}

function shapes(string $content) : array {
	return array_map(fn(Token $token) : string => $token->type->name.(strlen($token->value) > 0 ? chr(32).$token->value : strval(null)),tokens($content));
}

test('lexer : tokenizes a full declaration',function() : void {
	same(array(
		'IDENTIFIER messages','DOT .','IDENTIFIER sendMessage','CONSTRUCTOR fef48f62',
		'IDENTIFIER flags','COLON :','HASH #',
		'IDENTIFIER silent','COLON :','IDENTIFIER flags','DOT .','NUMBER 5','QUESTION ?','IDENTIFIER true',
		'IDENTIFIER entities','COLON :','IDENTIFIER flags','DOT .','NUMBER 3','QUESTION ?','IDENTIFIER Vector','LESS <','IDENTIFIER MessageEntity','GREATER >',
		'EQUALS =','IDENTIFIER Updates','SEMICOLON ;','END'
	),shapes('messages.sendMessage#fef48f62 flags:# silent:flags.5?true entities:flags.3?Vector<MessageEntity> = Updates;'));
});

test('lexer : tracks offsets , lines and columns',function() : void {
	$tokens = tokens("a#1 = A;\r\n\n\tbb#2c x:int\n\t\ty:long = B;");
	$positions = array_map(fn(Token $token) : array => array($token->value,$token->line,$token->column,$token->offset),$tokens);
	same(array('a',1,1,0),$positions[0]);
	same(array('1',1,2,1),$positions[1]);
	same(array('bb',3,2,12),$positions[5]);
	same(array('2c',3,4,14),$positions[6]);
	same(array('y',4,3,26),$positions[10]);
	same(array(strval(null),4,14,37),end($positions));
	same(3,$tokens[6]->length);
	same(17,$tokens[6]->end());
});

test('lexer : separates constructor ids from the natural type',function() : void {
	same(array('IDENTIFIER a','CONSTRUCTOR 1cb5c415','END'),shapes('a#1CB5C415'));
	same(array('IDENTIFIER flags','COLON :','HASH #','IDENTIFIER b','END'),shapes('flags:# b'));
	same(array('IDENTIFIER vector','HASH #','OPENBRACKET [','IDENTIFIER t','CLOSEBRACKET ]','END'),shapes('vector # [ t ]'));
	same(array('IDENTIFIER x','COLON :','HASH #','END'),shapes('x:#'));
	same(array('OPENBRACE {','IDENTIFIER n','COLON :','HASH #','CLOSEBRACE }','HASH #','END'),shapes('{n:#}#'));
	throws(SyntaxError::class,fn() : array => tokens('a#zz = A;'),'Malformed constructor id `#zz` , expected 1 to 8 hexadecimal digits in test.tl on line 1 , column 2');
	throws(SyntaxError::class,fn() : array => tokens('a# = A;'),'Malformed constructor id `#`');
	throws(SyntaxError::class,fn() : array => tokens('a#'),'Malformed constructor id `#`');
});

test('lexer : reads comments , sections , layers and symbols',function() : void {
	same(array('COMMENT LAYER 233','COMMENT block'.chr(10).'text','SECTION functions','LAYER 46','END'),shapes("// LAYER 233\n/* block\ntext */\n---functions---\n===46==="));
	same(array('OPENBRACE {','IDENTIFIER X','COLON :','IDENTIFIER Type','CLOSEBRACE }','BANG !','IDENTIFIER X','PERCENT %','IDENTIFIER T','NUMBER 4','STAR *','OPENPAREN (','CLOSEPAREN )','COMMA ,','END'),shapes('{X:Type} !X %T 4*(),'));
	same(array('END'),shapes(" \t\r\n"));
	same(array('END'),shapes(strval(null)));
	same(array('SECTION functions','LAYER 46','SECTION types','END'),shapes("--- functions ---\n===\t46 ===\n---types ---"));
	same(array(0,17,3,1),array(tokens('--- functions ---')[0]->offset,tokens('--- functions ---')[0]->length,tokens("a\n\n--- types ---")[1]->line,tokens("a\n\n--- types ---")[1]->column));
});

test('lexer : skips a byte order mark',function() : void {
	$tokens = tokens("\xef\xbb\xbfa#1 = A;\nb#2 = B;");
	same(array('a',1,1,3),array($tokens[0]->value,$tokens[0]->line,$tokens[0]->column,$tokens[0]->offset));
	same(array('b',2,1,12),array($tokens[5]->value,$tokens[5]->line,$tokens[5]->column,$tokens[5]->offset));
	same(array('END'),shapes("\xef\xbb\xbf"));
	throws(SyntaxError::class,fn() : array => tokens("a = A;\xef\xbb\xbf"),'Unexpected character `\\xef` in test.tl on line 1 , column 7');
});

test('lexer : reports malformed input with a location',function() : void {
	$error = throws(SyntaxError::class,fn() : array => tokens("ok#1 = Ok;\nbad#1 a:in\$t = Bad;"),'Unexpected character `$` in test.tl on line 2 , column 11');
	same(2,$error->row);
	same(11,$error->column);
	same('test.tl',$error->source);
	same('bad#1 a:in$t = Bad;'.chr(10).str_repeat(chr(32),10).chr(94),$error->excerpt);
	throws(SyntaxError::class,fn() : array => tokens('a#123456789 = A;'),'Malformed constructor id `#123456789`');
	throws(SyntaxError::class,fn() : array => tokens('a#12g = A;'),'Malformed constructor id `#12g`');
	throws(SyntaxError::class,fn() : array => tokens('a x:12abc = A;'),'Malformed number `12abc`');
	throws(SyntaxError::class,fn() : array => tokens('a = A; /* never closed'),'Unterminated comment');
	throws(SyntaxError::class,fn() : array => tokens('---types--'),'Malformed section marker');
	throws(SyntaxError::class,fn() : array => tokens('--types---'),'Malformed section marker');
	throws(SyntaxError::class,fn() : array => tokens('---  ---'),'Malformed section marker');
	throws(SyntaxError::class,fn() : array => tokens("---types\n---"),'Malformed section marker');
	throws(SyntaxError::class,fn() : array => tokens('---'),'Malformed section marker');
	throws(SyntaxError::class,fn() : array => tokens('=== 4'),'Malformed layer marker');
	throws(SyntaxError::class,fn() : array => tokens('===x==='),'Malformed layer marker');
	throws(SyntaxError::class,fn() : array => tokens("a = A;\n\x01"),'Unexpected character `\\x01` in test.tl on line 2 , column 1');
});

test('lexer : tokenizes the real schemas completely',function() : void {
	foreach(Suite::contents() as $source => $content):
		$lexer = new Lexer($content,$source);
		$count = 0;
		$previous = 0;
		do {
			$token = $lexer->next();
			truthy($token->offset >= $previous and trim($lexer->slice($previous,$token->offset - $previous)) === strval(null),'Some characters of '.$source.' were not tokenized before offset '.$token->offset);
			same($token->type === TokenType::CONSTRUCTOR ? chr(35).$token->value : $token->value,match($token->type){
				TokenType::COMMENT , TokenType::SECTION , TokenType::LAYER => $token->value,
				TokenType::CONSTRUCTOR => strtolower($lexer->slice($token->offset,$token->length)),
				default => $lexer->slice($token->offset,$token->length)
			});
			$previous = $token->end();
			$count++;
		} while($token->type !== TokenType::END);
		same(strlen($content),$token->offset,'The end of '.$source.' was not reached');
		truthy($count > 500,'Too few tokens in '.$source);
	endforeach;
});

?>