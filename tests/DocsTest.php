<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Compiler\Parser;

use Tak\Liveproto\Tl\DocBuilder;

use Tak\Liveproto\Docs\Catalog;

use Tak\Liveproto\Docs\Definition;

use Tak\Liveproto\Docs\Descriptions;

use Tak\Liveproto\Docs\History;

use Tak\Liveproto\Docs\Kind;

use Tak\Liveproto\Docs\Markdown;

use Tak\Liveproto\Docs\Output;

use Tak\Liveproto\Docs\Pages;

use Tak\Liveproto\Docs\Remote;

use Tak\Liveproto\Docs\Search;

use Tak\Liveproto\Docs\Site;

function catalog() : Catalog {
	static $catalog = null;
	return $catalog ??= Catalog::fromContents(Suite::contents());
}

function changelog() : string {
	$path = Suite::folder().DIRECTORY_SEPARATOR.'changelog.json';
	if(is_file($path) === false):
		$source = fn(int $layer) : array => array('url'=>'https://raw.githubusercontent.com/telegramdesktop/tdesktop/'.str_repeat(strval($layer % 10),40).'/Telegram/SourceFiles/mtproto/scheme/api.tl','commit'=>str_repeat(strval($layer % 10),40),'repository'=>$layer === 3 ? 'tdlib/td' : 'telegramdesktop/tdesktop','path'=>'Telegram/SourceFiles/mtproto/scheme/api.tl');
		$empty = array('added'=>array(),'removed'=>array(),'changed'=>array());
		$layers = array(
			array('layer'=>1,'previous'=>null,'date'=>'2020-01-01','source'=>$source(1),'files'=>array('scheme.tl'),'path'=>'schemas/layers/1','changes'=>array('constructors'=>array('added'=>array(array('name'=>'inputPeerUser','id'=>'7b8e7de6','type'=>'InputPeer','text'=>'inputPeerUser#7b8e7de6 user_id:int access_hash:long = InputPeer;'),array('name'=>'oldThing','id'=>'00000001','type'=>'OldThing','text'=>'oldThing#1 = OldThing;'))) + $empty,'methods'=>array('added'=>array(array('name'=>'messages.sendMessage','id'=>'0d9d75a4','type'=>'Updates','text'=>'messages.sendMessage#d9d75a4 peer:InputPeer message:string random_id:long = Updates;'))) + $empty,'types'=>array('added'=>array('InputPeer','OldThing'),'removed'=>array()))),
			array('layer'=>3,'previous'=>1,'date'=>null,'source'=>$source(3),'files'=>array('telegram_api.tl','mtproto_api.tl'),'path'=>'schemas/layers/3','changes'=>array('constructors'=>array('removed'=>array(array('name'=>'oldThing','id'=>'00000001','type'=>'OldThing','text'=>'oldThing#1 = OldThing;')),'changed'=>array(array('name'=>'inputPeerUser','type'=>'InputPeer','before'=>array('id'=>'7b8e7de6','text'=>'inputPeerUser#7b8e7de6 user_id:int access_hash:long = InputPeer;'),'after'=>array('id'=>'dde8a54c','text'=>'inputPeerUser#dde8a54c user_id:long access_hash:long = InputPeer;')))) + $empty,'methods'=>$empty,'types'=>array('added'=>array(),'removed'=>array('OldThing')))),
			array('layer'=>4,'previous'=>3,'date'=>'2020-03-01','source'=>$source(4),'files'=>array('api.tl','mtproto.tl'),'path'=>'schemas/layers/4','changes'=>array('constructors'=>$empty,'methods'=>$empty,'types'=>array('added'=>array(),'removed'=>array())))
		);
		file_put_contents($path,json_encode(array('version'=>1,'latest'=>4,'missing'=>array(2),'layers'=>$layers)));
	endif;
	return $path;
}

function site(? string $changelog = null,string $name = 'site') : array {
	static $sites = array();
	if(array_key_exists($name,$sites) === false):
		$folder = Suite::folder().DIRECTORY_SEPARATOR.$name;
		$sites[$name] = array($folder,DocBuilder::start(output : $folder,changelog : $changelog ?? changelog()));
	endif;
	return $sites[$name];
}

function settings() : array {
	static $settings = null;
	return $settings ??= Site::settings(DocBuilder::resources());
}

function english() : array {
	static $texts = null;
	return $texts ??= new Site(catalog(),new Descriptions(),new History(),DocBuilder::resources())->locale('en');
}

function files(string $folder,string $prefix = '') : array {
	$files = array();
	foreach(array_diff(scandir($folder),array(chr(46),chr(46).chr(46))) as $item):
		if(is_dir($folder.DIRECTORY_SEPARATOR.$item)):
			$files = array_merge($files,files($folder.DIRECTORY_SEPARATOR.$item,$prefix.$item.chr(47)));
		else:
			$files []= $prefix.$item;
		endif;
	endforeach;
	return $files;
}

test('docs : the catalog keeps every declaration of every schema',function() : void {
	$catalog = catalog();
	$expected = array();
	$total = 0;
	foreach(Suite::contents() as $source => $content):
		$declarations = Parser::fromString($content,$source)->declarations;
		same(count($declarations),$catalog->sources[$source]['declarations']);
		same($content,$catalog->sources[$source]['content']);
		foreach($declarations as $declaration):
			$expected []= $source.chr(32).$declaration->text;
			$total++;
		endforeach;
	endforeach;
	$actual = array_map(fn(array $builtin) : string => $builtin['source'].chr(32).$builtin['text'],$catalog->builtins);
	foreach(array(...array_values($catalog->methods),...array_values($catalog->constructors)) as $definition):
		foreach($definition->all() as $version):
			$actual []= $version->source.chr(32).$version->text();
		endforeach;
	endforeach;
	sort($expected);
	sort($actual);
	same($total,$catalog->count());
	same($expected,$actual,'The catalog does not hold exactly the declarations of the schemas');
	foreach($catalog->types as $type => $constructors):
		truthy(empty($constructors) === false,'The type '.$type.' has no constructor');
		truthy(array_all($constructors,fn(Definition $constructor) : bool => $constructor->type === $type and $catalog->constructors[$constructor->name] === $constructor));
	endforeach;
	same(count($catalog->constructors),array_sum(array_map(count(...),$catalog->types)));
});

test('docs : every definition belongs to exactly one group and has a unique address',function() : void {
	$catalog = catalog();
	foreach(array(Kind::METHOD,Kind::CONSTRUCTOR,Kind::TYPE) as $kind):
		$grouped = array();
		foreach($catalog->groups as $group => $kinds):
			same($kinds[$kind->value],array_values(array_unique($kinds[$kind->value])));
			foreach($kinds[$kind->value] as $name):
				same(strval($group),$catalog->group($kind,$name));
				$grouped []= $name;
			endforeach;
		endforeach;
		$names = array_map(strval(...),array_keys($catalog->table($kind)));
		sort($names);
		sort($grouped);
		same($names,$grouped,'The groups do not cover every '.$kind->value);
		$paths = array_map(fn(string $name) : string => strtolower($catalog->path($kind,$name)),$names);
		same(count($paths),count(array_unique($paths)),'Two definitions share an address on a case insensitive file system');
	endforeach;
	same(Catalog::COMMON,array_key_first($catalog->groups));
	same('messages',$catalog->group(Kind::METHOD,'messages.sendMessage'));
	same('messages',$catalog->group(Kind::TYPE,'messages.Messages'));
	same(Catalog::COMMON,$catalog->group(Kind::CONSTRUCTOR,'inputPeerUser'));
	same('secret',$catalog->group(Kind::CONSTRUCTOR,'secret.decryptedMessage'));
	$definition = $catalog->methods['messages.sendMessage'];
	same(array('type','InputPeer'),$catalog->resolve('InputPeer',$definition));
	same(array('core','flags'),$catalog->resolve(chr(35),$definition));
	same(array('core','true'),$catalog->resolve('true',$definition));
	same(array('type','Bool'),$catalog->resolve('Bool',$definition));
	same(array('core','vector'),$catalog->resolve('Vector',$definition));
	same(null,$catalog->resolve('X',$catalog->methods['invokeWithLayer']));
});

test('docs : the signature of every definition renders its raw text',function() : void {
	$catalog = catalog();
	$pages = new Pages($catalog,new Descriptions(),new History(),english(),settings());
	foreach(array(...array_values($catalog->methods),...array_values($catalog->constructors)) as $definition):
		foreach($definition->all() as $version):
			list($html) = $pages->signature($version);
			$raw = $version->text();
			$shown = html_entity_decode(strip_tags($html),ENT_QUOTES | ENT_HTML5,'UTF-8');
			same(implode(chr(32),Pages::tokens($raw)),implode(chr(32),Pages::tokens($shown)),'The signature of '.$version->name.' is rendered differently');
			if(preg_match('~data-raw="([^"]*)"~',$html,$match)):
				same($raw,html_entity_decode($match[1],ENT_QUOTES | ENT_HTML5,'UTF-8'));
			else:
				same($raw,$shown);
			endif;
		endforeach;
	endforeach;
	same('<span class="tl-name">a.b</span><ins><span class="tl-id">#1f</span></ins> <span class="tl-param">x</span><span class="tl-op">:</span><span class="tl-var">int</span> <ins><span class="tl-param">y</span><span class="tl-op">:</span><span class="tl-var">flags.0?Vector&lt;A&gt;</span></ins> <span class="tl-op">=</span> <span class="tl-var">B;</span>',$pages->plain('a.b#1f x:int y:flags.0?Vector<A> = B;',array(0=>'id',2=>true)));
});

test('docs : the descriptions are encoded in a stable order and pruned with the schema',function() : void {
	$descriptions = new Descriptions();
	$descriptions->put(Kind::METHOD,'messages.sendMessage','Sends  a message » to a chat',array('peer'=>'The destination','empty'=>strval(null)),array(array('code'=>400,'name'=>'PEER_ID_INVALID','description'=>'The peer is invalid')),'both',true);
	$descriptions->put(Kind::METHOD,'gone.method','Removed',array(),array(array('code'=>500,'name'=>'GONE','description'=>'Gone')),'users');
	$descriptions->put(Kind::METHOD,'messages.getDialogs','Returns the dialogs',access : 'nobody');
	$descriptions->put(Kind::CONSTRUCTOR,'inputPeerUser','A user',access : 'bots',business : true);
	same('Sends a message to a chat',$descriptions->of(Kind::METHOD,'messages.sendMessage'));
	same('The destination',$descriptions->parameter(Kind::METHOD,'messages.sendMessage','peer'));
	same(strval(null),$descriptions->parameter(Kind::METHOD,'messages.sendMessage','empty'));
	same(array(array('code'=>400,'name'=>'PEER_ID_INVALID','description'=>'The peer is invalid')),$descriptions->errors('messages.sendMessage'));
	same(array('both',true,null,false,null),array($descriptions->access('messages.sendMessage'),$descriptions->business('messages.sendMessage'),$descriptions->access('messages.getDialogs'),$descriptions->business('messages.getDialogs'),$descriptions->access('inputPeerUser')));
	same(array(true,false,true,false),array($descriptions->complete(Kind::METHOD,'messages.sendMessage'),$descriptions->complete(Kind::METHOD,'messages.getDialogs'),$descriptions->complete(Kind::CONSTRUCTOR,'inputPeerUser'),$descriptions->complete(Kind::TYPE,'InputPeer')));
	$descriptions->check(Kind::METHOD,'messages.getDialogs',200);
	$descriptions->check(Kind::METHOD,'messages.sendMessage',200);
	$descriptions->check(Kind::TYPE,'Gone',200);
	same(array(200,0),array($descriptions->checked(Kind::METHOD,'messages.getDialogs'),$descriptions->checked(Kind::METHOD,'messages.sendMessage')));
	truthy($descriptions->merge(Kind::METHOD,'messages.getDialogs',array('access'=>'users')));
	same(array('Returns the dialogs','users'),array($descriptions->of(Kind::METHOD,'messages.getDialogs'),$descriptions->access('messages.getDialogs')));
	same(false,$descriptions->merge(Kind::METHOD,'messages.sendMessage',array('description'=>strval(null),'params'=>array(),'errors'=>array(),'access'=>null)));
	same(array('both',true,1),array($descriptions->access('messages.sendMessage'),$descriptions->business('messages.sendMessage'),count($descriptions->errors('messages.sendMessage'))));
	same(1,$descriptions->prune(catalog()));
	same(array(false,0),array($descriptions->has(Kind::METHOD,'gone.method'),$descriptions->checked(Kind::TYPE,'Gone')));
	$encoded = $descriptions->encode();
	truthy(str_contains($encoded,'GONE') === false,'The error of a removed method is kept');
	same($encoded,new Descriptions(json_decode($encoded,true))->encode());
	$path = Suite::folder().DIRECTORY_SEPARATOR.'descriptions.json';
	file_put_contents($path,'{');
	throws(\RuntimeException::class,fn() : Descriptions => Descriptions::load($path),'is not a valid json file');
	same(strval(null),Descriptions::load($path.'.missing')->of(Kind::TYPE,'InputPeer'));
});

test('docs : the checked in descriptions are canonical and describe known definitions',function() : void {
	$path = DocBuilder::resources().DIRECTORY_SEPARATOR.'data'.DIRECTORY_SEPARATOR.'descriptions.json';
	$content = file_get_contents($path);
	$descriptions = Descriptions::load($path);
	same($content,$descriptions->encode(),'The descriptions file is not in its canonical form');
	truthy($descriptions->of(Kind::METHOD,'messages.sendMessage') !== strval(null));
	truthy(empty($descriptions->errors('messages.sendMessage')) === false);
	foreach($descriptions->errors('messages.sendMessage') as $error):
		truthy($error['code'] !== 0 and $error['name'] !== strval(null),'An error of messages.sendMessage has no code or no name');
	endforeach;
});

test('docs : the descriptions and the availability are read from a documentation page',function() : void {
	class_exists(\DOMDocument::class) || skip('The dom extension is not loaded');
	$html = '<html><body><div id="dev_page_content"><p>Sends a <a href="/x">message</a> to a chat</p><h3><a class="anchor" name="parameters"></a>Parameters</h3><table><thead><tr><th>Name</th><th>Type</th><th>Description</th></tr></thead><tbody><tr><td><strong>peer</strong></td><td><a href="/type/InputPeer">InputPeer</a></td><td>The destination</td></tr><tr><td><strong>message</strong></td><td>string</td><td>The  message &amp; text</td></tr></tbody></table><h3>Result</h3><p>Updates</p><h3><a class="anchor" name="bots-can-use-this-method"></a>Both users and bots can use this method</h3><h3>This method can be invoked over a business connection »</h3><h3>Possible errors</h3><table><tbody><tr><td>400</td><td>PEER_ID_INVALID</td><td>The provided peer id is invalid.</td></tr><tr><td>-503</td><td>Timeout</td><td>Timeout while fetching data.</td></tr></tbody></table><h3>Constructors</h3><table><tbody><tr><td><a href="/constructor/inputPeerUser">inputPeerUser</a></td><td>A user</td></tr></tbody></table></div></body></html>';
	same(array('description'=>'Sends a message to a chat','params'=>array('peer'=>'The destination','message'=>'The message & text'),'errors'=>array(array('code'=>400,'name'=>'PEER_ID_INVALID','description'=>'The provided peer id is invalid.'),array('code'=>-503,'name'=>'Timeout','description'=>'Timeout while fetching data.')),'constructors'=>array('inputPeerUser'=>'A user'),'access'=>'both','business'=>true),Remote::extract($html));
	same(array('description'=>strval(null),'params'=>array(),'errors'=>array(),'constructors'=>array(),'access'=>null,'business'=>false),Remote::extract(strval(null)));
	$heading = fn(string $title) : array => array_slice(Remote::extract('<div id="dev_page_content"><p>Text</p><h3>'.$title.'</h3></div>'),4);
	same(array('access'=>'users','business'=>false),$heading('Only users can use this method'));
	same(array('access'=>'bots','business'=>false),$heading('Only bots can use this method'));
	same(array('access'=>null,'business'=>false),$heading('Result'));
	same(array('page',strval(null),strval(null),null,null),array(Remote::page('page',200),Remote::page('gone',404),Remote::page(null,410),Remote::page('error',500),Remote::page(null,0)));
	$requested = array();
	$remote = new Remote(settings()['telegram'],function(array $urls) use(& $requested,$html) : array {
		$pages = array();
		foreach($urls as $url):
			$requested []= $url;
			$pages[$url] = match(true){
				str_ends_with($url,'/method/messages.sendMessage') => $html,
				str_ends_with($url,'/method/messages.sendMedia') => null,
				str_ends_with($url,'/method/messages.getDialogs') => '<div id="dev_page_content"><p></p><h3>Only users can use this method</h3></div>',
				default => strval(null)
			};
		endforeach;
		return $pages;
	});
	$descriptions = new Descriptions();
	$descriptions->put(Kind::METHOD,'messages.sendMessage','Old text');
	$descriptions->put(Kind::METHOD,'messages.sendMedia','Kept text');
	$descriptions->put(Kind::METHOD,'messages.getDialogs','Returns the dialogs');
	$statuses = array();
	$counts = $remote->refresh(catalog(),$descriptions,true,0,function(Kind $kind,string $name,string $status) use(& $statuses) : void {
		$statuses[$kind->value.chr(32).$name] = $status;
	});
	same(array('updated','failed','updated','empty'),array($statuses['method messages.sendMessage'],$statuses['method messages.sendMedia'],$statuses['method messages.getDialogs'],$statuses['type InputPeer']));
	same(array('Sends a message to a chat','both',true),array($descriptions->of(Kind::METHOD,'messages.sendMessage'),$descriptions->access('messages.sendMessage'),$descriptions->business('messages.sendMessage')));
	same(array('Returns the dialogs','users'),array($descriptions->of(Kind::METHOD,'messages.getDialogs'),$descriptions->access('messages.getDialogs')));
	same(array('Kept text',0),array($descriptions->of(Kind::METHOD,'messages.sendMedia'),$descriptions->checked(Kind::METHOD,'messages.sendMedia')));
	same(array(2,1,count($requested)),array($counts['updated'],$counts['failed'],$counts['fetched'] + $counts['failed']));
	same(catalog()->layer(),$descriptions->checked(Kind::TYPE,'InputPeer'));
	truthy(in_array(settings()['telegram'].'/type/InputPeer',$requested,true));
	truthy(array_all($requested,fn(string $url) : bool => str_contains($url,'secret.') === false and str_contains($url,'/constructor/resPQ') === false),'Only the definitions of the main schema have a page');
	$requested = array();
	$counts = $remote->refresh(catalog(),$descriptions);
	same(array(settings()['telegram'].'/method/messages.sendMedia'),$requested,'Only what failed is asked again while the layer is the same');
	same(array(1,1,0),array($counts['pending'],$counts['failed'],$counts['fetched']));
	$encoded = $descriptions->encode();
	$remote->refresh(catalog(),$descriptions,true,5);
	same($encoded,$descriptions->encode(),'Reading the same pages again changes the descriptions');
});

test('docs : the changelog is read into a timeline',function() : void {
	$history = History::load(changelog());
	same(array(1,3,4),array_keys($history->layers));
	same(array(2),$history->missing);
	same(4,$history->latest);
	same(array(array('layer'=>1,'change'=>'added'),array('layer'=>3,'change'=>'changed')),$history->timeline(Kind::CONSTRUCTOR,'inputPeerUser'));
	same(array(array('layer'=>1,'change'=>'added'),array('layer'=>3,'change'=>'removed')),$history->timeline(Kind::TYPE,'OldThing'));
	same(array(),$history->timeline(Kind::METHOD,'inputPeerUser'));
	same(array('methods'=>array('added'=>1,'changed'=>0,'removed'=>0),'constructors'=>array('added'=>2,'changed'=>0,'removed'=>0),'types'=>array('added'=>2,'changed'=>0,'removed'=>0)),$history->counts(1));
	same(3,$history->total(3));
	same(0,$history->total(4));
	same(null,$history->layers[1]['previous']);
	same(null,$history->layers[3]['date']);
	$missing = History::load(Suite::folder().DIRECTORY_SEPARATOR.'missing.json');
	same(array(),$missing->layers);
	same(0,$missing->latest);
	$odd = new History(array('layers'=>array('x',array('layer'=>'7'),array('layer'=>9,'changes'=>array('methods'=>array('added'=>array('a.b',array('id'=>'1'),array('name'=>'a.a'))))))));
	same(array(9),array_keys($odd->layers));
	same(array('a.a','a.b'),array_column($odd->layers[9]['changes']['methods']['added'],'name'));
	$path = Suite::folder().DIRECTORY_SEPARATOR.'broken.json';
	file_put_contents($path,'[');
	throws(\RuntimeException::class,fn() : History => History::load($path),'is not a valid json file');
	$mixed = new History(array('layers'=>array(
		array('layer'=>5,'format'=>'tl','date'=>'2020-01-01','source'=>array('repository'=>'first/client')),
		array('layer'=>6,'previous'=>5,'format'=>'json','compared'=>'json','source'=>array('repository'=>'second/client')),
		array('layer'=>7,'previous'=>6,'format'=>'json','compared'=>'json','source'=>array('repository'=>'second/client')),
		array('layer'=>8,'previous'=>7,'format'=>'tl','compared'=>'json','source'=>array('repository'=>'first/client')),
		array('layer'=>9,'previous'=>8,'source'=>array('repository'=>'third/client'))
	)));
	same(array(null,6,null,7,null),array_map($mixed->bridge(...),array(5,6,7,8,9)));
	same(array(array(),array(),array(),array(),array('first/client','third/client')),array_map($mixed->clients(...),array(5,6,7,8,9)));
	same(array(History::FORMAT,History::FORMAT,'json',null),array($mixed->layers[9]['format'],$mixed->layers[9]['compared'],$mixed->layers[6]['format'],$mixed->layers[6]['date']));
	$pages = new Pages(catalog(),new Descriptions(),$mixed,english(),settings());
	$markdown = new Markdown(catalog(),new Descriptions(),$mixed,english(),settings());
	foreach(array(6=>6,8=>7) as $layer => $archived):
		$page = $pages->layer($layer)['html'];
		truthy(str_contains($page,'data-t="layers.json" data-n="'.$archived.chr(34)) and str_contains($page,'layers.client') === false,'The page of layer '.$layer.' does not say that it is compared as JSON');
		truthy(str_contains($markdown->layer($layer),str_replace('{n}',strval($archived),english()['layers.json'])));
	endforeach;
	truthy(str_contains($pages->layer(9)['html'],'first/client , third/client') and str_contains($markdown->layer(9),'first/client , third/client'));
	truthy(str_contains($pages->layer(7)['html'],'class="notice"') === false or str_contains($pages->layer(7)['html'],'layers.same'));
	truthy(str_contains($pages->layers()['html'],'href="/layer/6/"') and str_contains($markdown->layers(),'| [Layer 6](layer/6/README.md) |  |'));
});

test('docs : the output writes atomically , skips unchanged files and removes only its own stale files',function() : void {
	$folder = Suite::folder().DIRECTORY_SEPARATOR.'output';
	mkdir($folder.DIRECTORY_SEPARATOR.'site',0777,true);
	file_put_contents($folder.DIRECTORY_SEPARATOR.'CNAME','example.org');
	file_put_contents($folder.DIRECTORY_SEPARATOR.'site'.DIRECTORY_SEPARATOR.'keep.txt','keep');
	$output = new Output($folder);
	$output->put('index.html','one');
	$output->put('a/b/index.html','two');
	$output->put('a/c.txt','three');
	$first = $output->finish();
	same(array(3,3,0,0,false),array($first['files'],$first['written'],$first['unchanged'],$first['removed'],$first['clean']));
	same(array('CNAME','a/b/index.html','a/c.txt','index.html','manifest.json','site/keep.txt'),files($folder));
	$output = new Output($folder);
	$output->put('index.html','one');
	$output->put('a/b/index.html','two');
	$output->put('a/c.txt','three');
	$second = $output->finish();
	same(array(3,0,3,0,true,$first['digest']),array($second['files'],$second['written'],$second['unchanged'],$second['removed'],$second['clean'],$second['digest']));
	same(array('digest'=>$first['digest'],'files'=>array('a/b/index.html','a/c.txt','index.html')),json_decode(file_get_contents($folder.DIRECTORY_SEPARATOR.'manifest.json'),true));
	$dry = new Output($folder,true);
	$dry->put('index.html','changed');
	$dry->put('new.html','new');
	$result = $dry->finish();
	same(array(2,2,false),array($result['written'],$result['removed'],$result['clean']));
	same('one',file_get_contents($folder.DIRECTORY_SEPARATOR.'index.html'));
	same(false,is_file($folder.DIRECTORY_SEPARATOR.'new.html'));
	file_put_contents($folder.DIRECTORY_SEPARATOR.'a'.DIRECTORY_SEPARATOR.'foreign.txt','foreign');
	$output = new Output($folder);
	$output->put('index.html','one');
	$output->put('a/c.txt','changed');
	$third = $output->finish();
	same(array(2,1,1,1,false),array($third['files'],$third['written'],$third['unchanged'],$third['removed'],$third['clean']));
	same(array('CNAME','a/c.txt','a/foreign.txt','index.html','manifest.json','site/keep.txt'),files($folder));
	same('changed',file_get_contents($folder.DIRECTORY_SEPARATOR.'a'.DIRECTORY_SEPARATOR.'c.txt'));
	same(array('a/c.txt','index.html'),json_decode(file_get_contents($folder.DIRECTORY_SEPARATOR.'manifest.json'),true)['files']);
	truthy($third['digest'] !== $first['digest']);
	$output = new Output($folder);
	$output->put('index.html','one');
	throws(\LogicException::class,fn() => $output->put('index.html','again'),'is generated twice');
	throws(\LogicException::class,fn() => $output->put('../escape.txt','x'),'can not be generated');
	throws(\LogicException::class,fn() => $output->put('/absolute.txt','x'),'can not be generated');
	throws(\LogicException::class,fn() => $output->put('manifest.json','x'),'can not be generated');
	same(false,is_file(dirname($folder).DIRECTORY_SEPARATOR.'escape.txt'));
	file_put_contents($folder.DIRECTORY_SEPARATOR.'manifest.json',json_encode(array('files'=>array('../CNAME','/etc/hostname','CNAME'))));
	$output = new Output($folder);
	$output->put('index.html','one');
	$output->finish();
	same(false,is_file($folder.DIRECTORY_SEPARATOR.'CNAME'),'A file of the previous manifest is removed when it is not generated again');
	truthy(is_file(dirname($folder).DIRECTORY_SEPARATOR.'CNAME') === false);
});

test('docs : the site is complete and is built again without a single change',function() : void {
	list($folder,$first) = site();
	$catalog = catalog();
	same(false,$first['clean']);
	same($first['files'],$first['written']);
	$second = DocBuilder::start(output : $folder,changelog : changelog());
	same(array(0,$first['files'],0,true,$first['digest']),array($second['written'],$second['unchanged'],$second['removed'],$second['clean'],$second['digest']));
	$dry = DocBuilder::start(output : $folder,changelog : changelog(),dry : true);
	same(true,$dry['clean']);
	$files = files($folder);
	same($first['files'] + 1,count($files));
	same(array(),array_values(array_filter($files,fn(string $file) : bool => str_ends_with($file,'.tmp'))));
	foreach(array(Kind::METHOD,Kind::CONSTRUCTOR,Kind::TYPE) as $kind):
		foreach(array_keys($catalog->table($kind)) as $name):
			truthy(is_file($folder.DIRECTORY_SEPARATOR.$catalog->path($kind,strval($name)).'index.html'),'The page of the '.$kind->value.chr(32).$name.' is missing');
		endforeach;
	endforeach;
	foreach(array_keys($catalog->groups) as $group):
		truthy(is_file($folder.DIRECTORY_SEPARATOR.'namespace'.DIRECTORY_SEPARATOR.$group.DIRECTORY_SEPARATOR.'index.html'),'The page of the namespace '.$group.' is missing');
	endforeach;
	foreach(array(...array_values($catalog->methods),...array_values($catalog->constructors)) as $definition):
		$markdown = @file_get_contents($folder.DIRECTORY_SEPARATOR.$catalog->path($definition->kind,$definition->name).Markdown::FILE);
		truthy(is_string($markdown) and str_contains($markdown,chr(10).$definition->text().chr(10)),'The markdown of '.$definition->name.' does not hold its declaration');
	endforeach;
	foreach(array(Kind::METHOD,Kind::CONSTRUCTOR,Kind::TYPE) as $kind):
		$listing = file_get_contents($folder.DIRECTORY_SEPARATOR.$kind->plural().'.md');
		foreach(array_keys($catalog->table($kind)) as $name):
			truthy(str_contains($listing,']('.$catalog->path($kind,strval($name)).Markdown::FILE.')'),'The markdown list of '.$kind->plural().' does not link '.$name);
		endforeach;
	endforeach;
	foreach(array('index.html','404.html','methods/index.html','types/index.html','constructors/index.html','core/index.html','schema/index.html','layers/index.html','layers/changes.json','compare/index.html','layer/1/index.html','layer/3/index.html','layer/4/index.html','README.md','methods.md','types.md','constructors.md','layers.md','layer/3/README.md','assets/site.css','assets/site.js','assets/shell.js','assets/icons.svg','search/index.json','sitemap.xml','robots.txt','.nojekyll','manifest.json') as $file):
		truthy(in_array($file,$files,true),'The file '.$file.' is missing');
	endforeach;
	foreach(Suite::contents() as $source => $content):
		same($content,file_get_contents($folder.DIRECTORY_SEPARATOR.'schema'.DIRECTORY_SEPARATOR.$source),'The schema file '.$source.' is not published byte for byte');
	endforeach;
	$page = file_get_contents($folder.DIRECTORY_SEPARATOR.'method'.DIRECTORY_SEPARATOR.'messages.sendMessage'.DIRECTORY_SEPARATOR.'index.html');
	$definition = $catalog->methods['messages.sendMessage'];
	foreach(array('<title>messages.sendMessage | ',chr(35).$definition->hex(),'id="signature"','id="parameters"','id="result"','id="errors"','id="related"','href="/type/InputPeer/"','href="/type/Updates/"','href="/namespace/messages/"','data-copy','rel="canonical" href="https://tl.liveproto.dev/method/messages.sendMessage/"') as $needle):
		truthy(str_contains($page,$needle),'The page of messages.sendMessage does not contain '.$needle);
	endforeach;
	foreach($definition->arguments as $argument):
		truthy(str_contains($page,'<code class="p-name" dir="ltr">'.$argument->name.'</code>'),'The parameter '.$argument->name.' is missing');
	endforeach;
	$type = file_get_contents($folder.DIRECTORY_SEPARATOR.'type'.DIRECTORY_SEPARATOR.'InputPeer'.DIRECTORY_SEPARATOR.'index.html');
	foreach($catalog->types['InputPeer'] as $constructor):
		truthy(str_contains($type,'href="/constructor/'.$constructor->name.'/"'),'The type InputPeer does not list '.$constructor->name);
	endforeach;
	truthy(str_contains($type,'href="/method/messages.sendMessage/"'),'The type InputPeer does not list the methods that accept it');
	$constructor = file_get_contents($folder.DIRECTORY_SEPARATOR.'constructor'.DIRECTORY_SEPARATOR.'inputPeerUser'.DIRECTORY_SEPARATOR.'index.html');
	truthy(str_contains($constructor,'href="/layer/3/#constructors-inputPeerUser"') and str_contains($constructor,'id="history"'),'The layer history of inputPeerUser is missing');
	$layer = file_get_contents($folder.DIRECTORY_SEPARATOR.'layer'.DIRECTORY_SEPARATOR.'3'.DIRECTORY_SEPARATOR.'index.html');
	truthy(str_contains($layer,'<del><span class="tl-id">#7b8e7de6</span></del>') and str_contains($layer,'<ins><span class="tl-id">#dde8a54c</span></ins>') and str_contains($layer,'<ins><span class="tl-param">user_id</span>'),'The difference of inputPeerUser is not marked');
	truthy(str_contains($layer,'tdlib/td') and str_contains($layer,'id="constructors-oldThing"'));
});

test('docs : every internal link and anchor of the site resolves',function() : void {
	list($folder) = site();
	$files = array_flip(files($folder));
	$anchors = array();
	$broken = array();
	$count = 0;
	$sources = array();
	foreach(array_keys($files) as $file):
		if(str_ends_with($file,'.html')):
			$content = file_get_contents($folder.DIRECTORY_SEPARATOR.$file);
			preg_match_all('~\s(?:href|src)="([^"]*)"~',$content,$matches);
			$sources[$file] = $matches[true];
			preg_match_all('~\sid="([^"]*)"~',$content,$matches);
			$anchors[$file] = array_flip(array_map(fn(string $id) : string => html_entity_decode($id,ENT_QUOTES | ENT_HTML5,'UTF-8'),$matches[true]));
		endif;
	endforeach;
	preg_match_all('~href=\\\\"(/[^"\\\\]*)\\\\"~',file_get_contents($folder.DIRECTORY_SEPARATOR.'assets'.DIRECTORY_SEPARATOR.'shell.js'),$matches);
	$sources['assets/shell.js'] = $matches[true];
	truthy(count($sources['assets/shell.js']) > 30,'The links of the shell were not found');
	foreach($sources as $file => $links):
		foreach($links as $link):
			$link = html_entity_decode($link,ENT_QUOTES | ENT_HTML5,'UTF-8');
			if(preg_match('~^(?:https?:|mailto:|data:|//)~',$link)):
				continue;
			endif;
			$count++;
			list($path,$fragment) = explode(chr(35),$link,2) + array(1=>null);
			$path = rawurldecode(strval(strtok($path,chr(63))));
			if($path === strval(null)):
				$target = $file;
			elseif(str_starts_with($path,chr(47))):
				$target = substr($path,1);
			else:
				$broken []= $file.' : '.$link;
				continue;
			endif;
			if($target === strval(null) or str_ends_with($target,chr(47))):
				$target .= 'index.html';
			endif;
			if(array_key_exists($target,$files) === false):
				$broken []= $file.' : '.$link;
			elseif(is_null($fragment) === false and $fragment !== strval(null) and isset($anchors[$target]) and array_key_exists(rawurldecode($fragment),$anchors[$target]) === false):
				$broken []= $file.' : '.$link;
			endif;
		endforeach;
	endforeach;
	truthy($count > 100000,'Only '.$count.' links were found');
	same(array(),array_slice($broken,0,10),count($broken).' links do not resolve');
	$titles = array();
	$count = 0;
	foreach(array_filter(array_keys($files),fn(string $file) : bool => str_ends_with($file,'.md')) as $file):
		$content = preg_replace('~^```.*?^```$~ms',strval(null),file_get_contents($folder.DIRECTORY_SEPARATOR.$file));
		same(0,substr_count($content,str_repeat(chr(96),3)),'A code block of '.$file.' is not closed');
		preg_match_all('~^#+ (.+)$~m',$content,$matches);
		$titles[$file] = array_map(fn(string $title) : string => str_replace(chr(32),chr(45),preg_replace('~[^a-z0-9 _-]~',strval(null),strtolower($title))),$matches[true]);
		preg_match_all('~\]\(([^)\s]+)\)~',$content,$matches);
		$sources[$file] = array_filter($matches[true],fn(string $link) : bool => preg_match('~^https?://~',$link) === 0);
	endforeach;
	foreach(array_intersect_key($sources,$titles) as $file => $links):
		foreach($links as $link):
			$count++;
			list($path,$fragment) = explode(chr(35),$link,2) + array(1=>null);
			$parts = array();
			foreach(explode(chr(47),$path === strval(null) ? $file : ltrim(dirname($file).chr(47).$path,'./')) as $part):
				if($part === '..'):
					array_pop($parts);
				elseif($part !== chr(46)):
					$parts []= $part;
				endif;
			endforeach;
			$target = implode(chr(47),$parts);
			if(array_key_exists($target,$files) === false or (is_null($fragment) === false and in_array($fragment,$titles[$target] ?? array($fragment),true) === false)):
				$broken []= $file.' : '.$link;
			endif;
		endforeach;
	endforeach;
	truthy($count > 50000,'Only '.$count.' markdown links were found');
	same(array(),array_slice($broken,0,10),count($broken).' markdown links do not resolve');
});

test('docs : the search index and the json schemas describe every definition',function() : void {
	list($folder) = site();
	$catalog = catalog();
	$content = file_get_contents($folder.DIRECTORY_SEPARATOR.'search'.DIRECTORY_SEPARATOR.'index.json');
	same(Search::index($catalog,Descriptions::load(DocBuilder::resources().DIRECTORY_SEPARATOR.'data'.DIRECTORY_SEPARATOR.'descriptions.json'),History::load(changelog())),$content);
	$index = json_decode($content,true,flags : JSON_THROW_ON_ERROR);
	same(Search::KINDS,$index['kinds']);
	same($catalog->layer(),$index['layer']);
	$names = array_fill(0,count(Search::KINDS),array());
	foreach($index['items'] as $item):
		$names[$item[0]] []= $item[1];
		if($item[0] < 3):
			$kind = Kind::from(Search::KINDS[$item[0]]);
			$position = strrpos($item[1],chr(46));
			truthy(is_file($folder.DIRECTORY_SEPARATOR.$kind->value.DIRECTORY_SEPARATOR.(empty($item[7]) ? $item[1] : $item[7]).DIRECTORY_SEPARATOR.'index.html'),'The search result '.$item[1].' has no page');
			same($catalog->group($kind,$item[1]),empty($item[6]) ? ($position === false ? Catalog::COMMON : substr($item[1],0,$position)) : $item[6]);
		endif;
	endforeach;
	foreach(array(Kind::METHOD,Kind::CONSTRUCTOR,Kind::TYPE) as $position => $kind):
		$expected = array_map(strval(...),array_keys($catalog->table($kind)));
		sort($expected);
		sort($names[$position]);
		same($expected,$names[$position],'The search index does not list every '.$kind->value);
	endforeach;
	same(array_map(strval(...),array_keys($catalog->groups)),$names[3]);
	same(array('4','3','1'),$names[4]);
	$history = History::load(changelog());
	$changes = json_decode(file_get_contents($folder.DIRECTORY_SEPARATOR.'layers'.DIRECTORY_SEPARATOR.'changes.json'),true,flags : JSON_THROW_ON_ERROR);
	same(array(1,3,4),array_column($changes['layers'],'layer'));
	foreach($changes['layers'] as $layer):
		same($history->counts($layer['layer']),array_map(fn(array $section) : array => array('added'=>count($section['added']),'changed'=>count($section['changed'] ?? array()),'removed'=>count($section['removed'])),array_intersect_key($layer,History::SECTIONS)));
	endforeach;
	same(array('inputPeerUser#7b8e7de6 user_id:int access_hash:long = InputPeer;','inputPeerUser#dde8a54c user_id:long access_hash:long = InputPeer;'),$changes['layers'][1]['constructors']['changed'][0]);
	$starters = Search::starters($catalog,new Descriptions());
	same(6,count($starters));
	truthy(array_all($starters,fn(array $starter) : bool => $catalog->has(Kind::from(Search::KINDS[$starter[0]]),$starter[1])));
	truthy(str_contains(file_get_contents($folder.DIRECTORY_SEPARATOR.'assets'.DIRECTORY_SEPARATOR.'site.js'),'"starters":'.json_encode(Search::starters($catalog,Descriptions::load(DocBuilder::resources().DIRECTORY_SEPARATOR.'data'.DIRECTORY_SEPARATOR.'descriptions.json')))));
	$entry = current(array_filter($index['items'],fn(array $item) : bool => $item[0] === 0 and $item[1] === 'messages.sendMessage'));
	truthy(str_contains($entry[2],$catalog->methods['messages.sendMessage']->hex()));
	same('Updates',$entry[3]);
	truthy(str_contains(chr(32).$entry[5].chr(32),' reply_to '));
	foreach(Suite::contents() as $source => $content):
		$schema = json_decode(file_get_contents($folder.DIRECTORY_SEPARATOR.'schema'.DIRECTORY_SEPARATOR.basename($source,'.tl').'.json'),true,flags : JSON_THROW_ON_ERROR);
		$plain = array_filter(Parser::fromString($content,$source)->declarations,fn(object $declaration) : bool => $declaration->isPlain());
		same(count(array_filter($plain,fn(object $declaration) : bool => $declaration->function)),count($schema['methods']));
		same(count(array_filter($plain,fn(object $declaration) : bool => $declaration->function === false)),count($schema['constructors']));
		same($catalog->layer($source),$schema['layer']);
	endforeach;
	$schema = json_decode(file_get_contents($folder.DIRECTORY_SEPARATOR.'schema'.DIRECTORY_SEPARATOR.'api.json'),true);
	$user = current(array_filter($schema['constructors'],fn(array $item) : bool => $item['predicate'] === 'inputPeerUser'));
	same(array('id'=>strval(unpack('l',pack('V',0xdde8a54c))[true]),'predicate'=>'inputPeerUser','params'=>array(array('name'=>'user_id','type'=>'long'),array('name'=>'access_hash','type'=>'long')),'type'=>'InputPeer'),$user);
});

test('docs : the availability of a method is shown on its page , in the lists and in the markdown',function() : void {
	$catalog = catalog();
	$descriptions = new Descriptions();
	$descriptions->put(Kind::METHOD,'messages.sendMessage','Sends a message',access : 'both',business : true);
	$descriptions->put(Kind::METHOD,'messages.getDialogs','Returns the dialogs',access : 'users');
	$descriptions->put(Kind::METHOD,'bots.setBotCommands','Sets the commands',access : 'bots');
	$pages = new Pages($catalog,$descriptions,new History(),english(),settings());
	$page = $pages->definition($catalog->methods['messages.sendMessage'])['html'];
	truthy(str_contains($page,'badge-access-both') and str_contains($page,'data-t="access.both"') and str_contains($page,'data-t="access.business"'));
	truthy(str_contains($pages->definition($catalog->methods['messages.getDialogs'])['html'],'badge-access-users'));
	truthy(str_contains($pages->definition($catalog->methods['messages.sendMedia'])['html'],'badge-access') === false,'A method without a known availability shows one');
	$listing = $pages->listing(Kind::METHOD)['html'];
	same(array(1,1,1),array(substr_count($listing,'data-access="both"'),substr_count($listing,'data-access="users"'),substr_count($listing,'data-access="bots"')));
	truthy(str_contains($listing,'data-filter-access="bots"'));
	truthy(str_contains(new Pages($catalog,new Descriptions(),new History(),english(),settings())->listing(Kind::METHOD)['html'],'data-filter-access') === false);
	$markdown = new Markdown($catalog,$descriptions,new History(),english(),settings());
	$texts = english();
	truthy(str_contains($markdown->definition($catalog->methods['messages.sendMessage']),'* '.$texts['access.title'].' : '.$texts['access.both'].' , '.$texts['access.business'].chr(10)));
	truthy(str_contains($markdown->listing(Kind::METHOD),'| '.$texts['access.bots'].' | Sets the commands |'));
	truthy(str_contains(new Markdown($catalog,new Descriptions(),new History(),english(),settings())->listing(Kind::METHOD),$texts['access.title']) === false);
	same('a\\|b \\<c\\> \\*d\\* &amp; e f',Markdown::escape("a|b <c> *d* & e\nf"));
});

test('docs : the site is built without a changelog and cleans the pages of removed layers',function() : void {
	list($folder,$first) = site();
	$copy = Suite::folder().DIRECTORY_SEPARATOR.'changelog-short.json';
	$data = json_decode(file_get_contents(changelog()),true);
	array_pop($data['layers']);
	file_put_contents($copy,json_encode($data));
	$shorter = DocBuilder::start(output : $folder,changelog : $copy);
	same(2,$shorter['removed']);
	same(false,is_dir($folder.DIRECTORY_SEPARATOR.'layer'.DIRECTORY_SEPARATOR.'4'));
	$none = DocBuilder::start(output : $folder,changelog : Suite::folder().DIRECTORY_SEPARATOR.'missing.json');
	same(5,$none['removed']);
	same(false,is_file($folder.DIRECTORY_SEPARATOR.Markdown::LAYERS));
	same(false,is_dir($folder.DIRECTORY_SEPARATOR.'layer'));
	truthy(is_file($folder.DIRECTORY_SEPARATOR.'layers'.DIRECTORY_SEPARATOR.'index.html'));
	truthy(str_contains(file_get_contents($folder.DIRECTORY_SEPARATOR.'constructor'.DIRECTORY_SEPARATOR.'inputPeerUser'.DIRECTORY_SEPARATOR.'index.html'),'id="history"') === false);
	$again = DocBuilder::start(output : $folder,changelog : changelog());
	same(array(0,$first['digest']),array($again['removed'],$again['digest']));
	throws(\RuntimeException::class,fn() : array => DocBuilder::start(output : $folder,resources : Suite::folder().DIRECTORY_SEPARATOR.'nowhere'),'The documentation resources were not found');
});

test('docs : the locales translate the same texts',function() : void {
	$site = new Site(catalog(),new Descriptions(),new History(),DocBuilder::resources());
	$english = $site->locale('en');
	$persian = $site->locale('fa');
	same(array_keys($english),array_keys($persian));
	foreach($english as $key => $text):
		truthy(is_string($text) and $text !== strval(null) and is_string($persian[$key]) and $persian[$key] !== strval(null),'The text '.$key.' is empty');
		same(substr_count($text,'{n}'),substr_count($persian[$key],'{n}'),'The text '.$key.' does not keep its number');
	endforeach;
	same(DocBuilder::layer(),catalog()->layer());
	same(DocBuilder::layer(true),catalog()->layer('secret.tl'));
});

?>