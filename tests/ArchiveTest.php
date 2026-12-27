<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

use Tak\Liveproto\Compiler\Parser;

use Tak\Liveproto\Compiler\SyntaxError;

use Tak\Liveproto\Tools\Archive;

use Tak\Liveproto\Tools\Changelog;

use Tak\Liveproto\Tools\Git;

use Tak\Liveproto\Tools\Json;

use Tak\Liveproto\Tools\Release;

use Tak\Liveproto\Tools\Snapshot;

use Tak\Liveproto\Tools\Sync;

function snapshot(int $layer,array $contents,string $repository = 'telegramdesktop/tdesktop') : array {
	$files = array();
	foreach($contents as $name => $content):
		$files []= array('name'=>$name,'path'=>'scheme/'.$name,'commit'=>sha1($name.$content),'date'=>'2026-01-01T00:00:00+00:00','url'=>'https://raw.githubusercontent.com/'.$repository.'/'.sha1($name.$content).'/scheme/'.$name,'blob'=>sha1('blob '.strlen($content).chr(0).$content),'sha256'=>hash('sha256',$content),'size'=>strlen($content));
	endforeach;
	return array(array('layer'=>$layer,'repository'=>$repository,'branch'=>'dev','commit'=>$files[0]['commit'],'date'=>$files[0]['date'],'evidence'=>array('path'=>$files[0]['path'],'commit'=>$files[0]['commit'],'url'=>$files[0]['url'],'match'=>'// LAYER '.$layer),'files'=>$files),$contents,'2026-01-02T00:00:00+00:00');
}

function upstream(string $name) : Git {
	$folder = Suite::folder().DIRECTORY_SEPARATOR.$name.chr(45).bin2hex(random_bytes(3));
	mkdir($folder,0777,true);
	$git = new Git($folder);
	$git->run('init','--quiet','--initial-branch=main');
	return $git;
}

function push(Git $git,array $files,string $message) : string {
	foreach($files as $path => $content):
		$file = $git->folder.DIRECTORY_SEPARATOR.str_replace(chr(47),DIRECTORY_SEPARATOR,$path);
		is_dir(dirname($file)) || mkdir(dirname($file),0777,true);
		file_put_contents($file,$content);
	endforeach;
	$git->run('add','--all');
	$git->run('-c','user.name=tests','-c','user.email=tests@localhost','-c','commit.gpgsign=false','commit','--quiet','--message',$message);
	return $git->head();
}

test('archive : every archived layer matches its checksums and still parses',function() : void {
	$archive = new Archive();
	same(array(),$archive->verify());
	truthy(count($archive->layers()) >= 207,'Archived layers were lost');
	same(count($archive->snapshots()),count($archive->index()['layers']));
	same(array(),array_intersect($archive->missing(),array_keys($archive->layers())));
	truthy(new Changelog($archive)->current(),'The changelog is out of date , run php tools/run.php changelog');
	foreach($archive->snapshots() as $snapshot):
		truthy(str_starts_with($snapshot->metadata['files'][0]['url'],'https://raw.githubusercontent.com/'.$snapshot->repository.chr(47).$snapshot->metadata['commit'].chr(47)),'The source of '.$snapshot->path.' is not pinned to its commit');
	endforeach;
});

test('archive : a snapshot is never overwritten and a changed layer becomes a revision',function() : void {
	$archive = new Archive(Suite::folder().DIRECTORY_SEPARATOR.'immutable'.DIRECTORY_SEPARATOR.'schemas');
	$first = $archive->store(...snapshot(5,array('api.tl'=>'boolFalse#bc799737 = Bool;'.chr(10).'// LAYER 5'.chr(10))));
	$second = $archive->store(...snapshot(5,array('api.tl'=>'boolTrue#997275b5 = Bool;'.chr(10).'// LAYER 5'.chr(10))));
	$archive->store(...snapshot(7,array('api.tl'=>'null#56730bcc = Null;'.chr(10).'// LAYER 7'.chr(10),'mtproto.tl'=>'ping#7abe77ec ping_id:long = Pong;'.chr(10))));
	$archive->write();
	same(array('schemas/layers/5','schemas/layers/5/revisions/2'),array($first->path,$second->path));
	same(array(1,2),array($first->revision,$second->revision));
	same('boolFalse#bc799737 = Bool;'.chr(10).'// LAYER 5'.chr(10),$first->main());
	same(2,$archive->layers()[5]->revision);
	same(array(1,2,3,4,6),$archive->missing());
	same(7,$archive->latest()->layer);
	same(array(),$archive->verify());
	mkdir($archive->folder(5,3),0777,true);
	throws(\RuntimeException::class,fn() : Snapshot => $archive->store(...snapshot(5,array('api.tl'=>'true#3fedd339 = True;'.chr(10)))),'never overwritten');
	rmdir($archive->folder(5,3));
	throws(\RuntimeException::class,function() use($archive) : void {
		list($metadata,$contents,$imported) = snapshot(9,array('api.tl'=>'true#3fedd339 = True;'.chr(10)));
		$archive->store($metadata,array('api.tl'=>'true#3fedd339 = Bool;'.chr(10)),$imported);
	},'checksums');
	same(false,is_dir($archive->folder(9)));
	file_put_contents($first->folder.DIRECTORY_SEPARATOR.'api.tl','boolFalse#bc799737 = Bool ;'.chr(10).'// LAYER 5'.chr(10));
	file_put_contents($second->folder.DIRECTORY_SEPARATOR.'notes.txt','x');
	unlink($archive->folder(7).DIRECTORY_SEPARATOR.'mtproto.tl');
	$problems = implode(chr(10),$archive->verify());
	truthy(str_contains($problems,'schemas/layers/5/api.tl does not match its checksums'));
	truthy(str_contains($problems,'Unexpected entry schemas/layers/5/revisions/2/notes.txt'));
	truthy(str_contains($problems,'schemas/layers/7/mtproto.tl is missing'));
});

test('changelog : added , removed and changed declarations are detected',function() : void {
	$before = Changelog::declarations(array('api.tl'=>implode(chr(10),array(
		'user#00000001 id:long name:string = User;',
		'chat#00000002 id:long = Chat;',
		'gone#00000003 = Gone;',
		'---functions---',
		'users.get#00000010 id:long = User;',
		'users.drop#00000011 id:long = Bool;'
	))));
	$after = Changelog::declarations(array('api.tl'=>implode(chr(10),array(
		'user#000000a1 flags:# id:long name:flags.0?string premium:flags.1?true = User;',
		'chat#00000002  id:long   =   Chat;',
		'fresh#4 value:int = Fresh;',
		'---functions---',
		'users.get#00000010 id:long = users.User;',
		'users.find#00000012 query:string = Vector<User>;'
	))));
	$changes = Changelog::compare($before,$after);
	same(array(array('name'=>'fresh','id'=>'00000004','type'=>'Fresh','text'=>'fresh#4 value:int = Fresh;')),$changes['constructors']['added']);
	same(array('gone'),array_column($changes['constructors']['removed'],'name'));
	same(array(array('name'=>'user','type'=>'User','before'=>array('id'=>'00000001','text'=>'user#00000001 id:long name:string = User;'),'after'=>array('id'=>'000000a1','text'=>'user#000000a1 flags:# id:long name:flags.0?string premium:flags.1?true = User;'))),$changes['constructors']['changed']);
	same(array(array('users.find'),array('users.drop'),array('users.get')),array_map(fn(array $list) : array => array_column($list,'name'),array_values($changes['methods'])));
	same(array('added'=>array('Fresh'),'removed'=>array('Gone')),$changes['types']);
	same(8,Changelog::count($changes));
	same(0,Changelog::count(Changelog::compare($after,$after)));
	$notes = Changelog::notes(array(array('title'=>'Layer 2','entry'=>array('layer'=>2,'previous'=>1,'revision'=>1,'date'=>'2026-01-01','source'=>array('repository'=>'a/b','commit'=>str_repeat('c',40),'url'=>'https://example.org/api.tl'),'changes'=>$changes),'previous'=>array('layer'=>1,'source'=>array('repository'=>'a/b')))));
	truthy(str_starts_with($notes,'## Layer 2'.chr(10)));
	truthy(str_contains($notes,'+ fresh#4 value:int = Fresh;') and str_contains($notes,'- gone#00000003 = Gone;') and str_contains($notes,'| Constructors | 1 | 1 | 1 |'));
});

test('changelog : the same archive always renders the same documents',function() : void {
	$archive = new Archive(Suite::folder().DIRECTORY_SEPARATOR.'changelog'.DIRECTORY_SEPARATOR.'schemas');
	$archive->store(...snapshot(3,array('api.tl'=>'user#00000001 id:long = User;'.chr(10).'// LAYER 3'.chr(10))));
	$archive->store(...snapshot(6,array('telegram_api.tl'=>'user#00000002 id:long name:string = User;'.chr(10).'chat#00000003 = Chat;'.chr(10)),'tdlib/td'));
	$changelog = new Changelog($archive);
	$data = $changelog->build();
	same(array(1,6,array(1,2,4,5)),array($data['version'],$data['latest'],$data['missing']));
	same(array(array(3,null),array(6,3)),array_map(fn(array $entry) : array => array($entry['layer'],$entry['previous']),$data['layers']));
	same(array('schemas/layers/6','tdlib/td',array('telegram_api.tl'),'2026-01-01'),array($data['layers'][1]['path'],$data['layers'][1]['source']['repository'],$data['layers'][1]['files'],$data['layers'][1]['date']));
	same(array('chat'),array_column($data['layers'][1]['changes']['constructors']['added'],'name'));
	$markdown = $changelog->markdown($data);
	truthy(str_contains($markdown,'## Layer 6') and str_contains($markdown,'compared with layer 3 ( 4 - 5 not archived )') and str_contains($markdown,'different sources'));
	truthy(str_contains($markdown,'* `user` : id `00000001` → `00000002` , added `name:string`'));
	truthy(str_contains($markdown,'The first archived layer , 1 constructors and 0 methods'));
	same(false,$changelog->current());
	same(true,$changelog->write());
	same(false,$changelog->write());
	same(true,$changelog->current());
	same($data,json_decode(file_get_contents($archive->root.DIRECTORY_SEPARATOR.'changelog.json'),true));
});

test('release : the next version increments the patch only',function() : void {
	same('V2.0.1',Release::next('V2.0.0'));
	same('v2.1.8',Release::next('v2.1.7'));
	same('v2.1.10',Release::next('v2.1.9'));
	same('1.9.100',Release::next('1.9.99'));
	same(array('v0.9.9','V1.5.9','V1.5.10','v2.0.0'),array_keys(Release::versions(array('v2.0.0','V1.5.10','latest','V1.5.9','v0.9.9','v3','2.0.0-beta','x1.2.3'))));
	throws(\InvalidArgumentException::class,fn() : string => Release::next('2.0'));
});

test('release : only a newer layer that passes the compiler is installed',function() : void {
	$root = Suite::folder().DIRECTORY_SEPARATOR.'release';
	$target = $root.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Tl'.DIRECTORY_SEPARATOR.'api.tl';
	mkdir(dirname($target),0777,true);
	$installed = file_get_contents(dirname(__DIR__).DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Tl'.DIRECTORY_SEPARATOR.'api.tl');
	file_put_contents($target,$installed);
	preg_match('~^// LAYER (\d+)\s*$~m',$installed,$match);
	$layer = intval($match[1]);
	$body = substr($installed,strlen(Release::header()));
	same(Release::header().$body,$installed,'The installed schema lost its header');
	$bump = fn(int $number,string $content) : string => str_replace('// LAYER '.$layer,'// LAYER '.$number,$content);
	$attempt = function(int $number,string $content) use($root) : array {
		$archive = new Archive($root.DIRECTORY_SEPARATOR.bin2hex(random_bytes(3)).DIRECTORY_SEPARATOR.'schemas');
		$archive->store(...snapshot($number,array('api.tl'=>$content)));
		return new Release($archive,$root)->apply();
	};
	throws(SyntaxError::class,fn() : array => $attempt($layer + 1,$bump($layer + 1,'broken#zz = ;'.chr(10).$body)));
	throws(\Exception::class,fn() : array => $attempt($layer + 1,$bump($layer + 1,'boolFalse#bc799737 = Other;'.chr(10).$body)),'boolFalse');
	throws(\RuntimeException::class,fn() : array => $attempt($layer + 2,$bump($layer + 1,$body)),'declares layer');
	throws(\RuntimeException::class,fn() : array => $attempt($layer - 1,$bump($layer - 1,$body)),'older than the installed layer');
	throws(\RuntimeException::class,fn() : array => $attempt($layer + 1,$bump($layer + 1,implode(chr(10),array_slice(explode(chr(10),$body),0,200)).chr(10).'// LAYER '.$layer.chr(10))),'more than a quarter');
	same($installed,file_get_contents($target),'A rejected layer changed the installed schema');
	$result = $attempt($layer,$body);
	same(array(false,$layer,$layer),array($result['changed'],$result['layer'],$result['from']));
	$next = $bump($layer + 1,'fresh#0badc0de value:int = Fresh;'.chr(10).$body);
	$result = $attempt($layer + 1,$next);
	same(array(true,$layer + 1,$layer),array($result['changed'],$result['layer'],$result['from']));
	same(Release::header().$next,file_get_contents($target));
	same($layer + 1,new Release(new Archive($root.DIRECTORY_SEPARATOR.'none'),$root)->layer());
});

test('release : a layer of TDLib is installed after the core types of the installed schema',function() : void {
	$root = Suite::folder().DIRECTORY_SEPARATOR.'derived';
	$target = $root.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Tl'.DIRECTORY_SEPARATOR.'api.tl';
	mkdir(dirname($target),0777,true);
	$installed = file_get_contents(dirname(__DIR__).DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Tl'.DIRECTORY_SEPARATOR.'api.tl');
	file_put_contents($target,$installed);
	$layer = Parser::fromString($installed,'api.tl')->layer;
	$real = new Archive()->layers()[194];
	same('tdlib/td',$real->repository);
	$old = new Release(new Archive(),$root)->content($real,$installed);
	truthy(str_starts_with($old,Release::header().'boolFalse#bc799737 = Bool;') and str_ends_with($old,chr(10).chr(10).'// LAYER 194'.chr(10)));
	same(array(194,false,false),array(Parser::fromString($old,'api.tl')->layer,str_contains($old,'ipPort#'),str_contains($old,'test.useConfigSimple')));
	$first = strtok(Release::body($real->main(),194),chr(10));
	$position = strpos($installed,chr(10).$first.chr(10)) + 1;
	$core = substr($installed,0,$position);
	$rest = trim(preg_replace('~^// LAYER \d+\s*$~m',strval(null),substr($installed,$position)));
	$body = substr_replace($rest,chr(10).'fresh#0badc0de value:int = Fresh;'.chr(10),strpos($rest,chr(10).'---functions---'),0);
	$library = 'int ? = Int;'.chr(10).'ipPort#d433ad73 ipv4:int port:int = IpPort;'.chr(10).chr(10).'---functions---'.chr(10).chr(10).'test.useConfigSimple = help.ConfigSimple;'.chr(10).chr(10).'---types---'.chr(10).chr(10);
	$attempt = function(string $content) use($root,$layer) : array {
		$archive = new Archive($root.DIRECTORY_SEPARATOR.bin2hex(random_bytes(3)).DIRECTORY_SEPARATOR.'schemas');
		$archive->store(...snapshot($layer + 1,array('telegram_api.tl'=>$content),'tdlib/td'));
		return new Release($archive,$root)->apply();
	};
	throws(\RuntimeException::class,fn() : array => $attempt('boolFalse#bc799737 = Bool;'.chr(10)),'no types section');
	throws(\RuntimeException::class,fn() : array => $attempt($library.'unknown#00000001 = Unknown;'.chr(10)),'does not continue the core types');
	throws(\Exception::class,fn() : array => $attempt($library.str_replace('fresh#0badc0de value:int','fresh#0badc0de value:Missing',$body).chr(10)),'Missing');
	same($installed,file_get_contents($target));
	$result = $attempt($library.$body.chr(10));
	same(array(true,$layer + 1,$layer),array($result['changed'],$result['layer'],$result['from']));
	same($core.$body.chr(10).chr(10).'// LAYER '.($layer + 1).chr(10),file_get_contents($target));
	same(false,$attempt($library.$body.chr(10))['changed']);
});

test('release : the notes walk through every layer between two schemas',function() : void {
	$archive = new Archive();
	$release = new Release($archive);
	$layers = array_filter($archive->layers(),fn(Snapshot $snapshot) : bool => $snapshot->repository === $release->origin->repository);
	list($first,$middle,$last) = array_slice($layers,-3);
	$notes = $release->notes(Release::prepare($first->main()),Release::prepare($last->main()));
	same(2,substr_count($notes,chr(10).'## Layer ') + 1);
	truthy(str_starts_with($notes,'## '.$middle->label().chr(10)) and str_contains($notes,chr(10).'## '.$last->label().chr(10)));
	truthy(str_contains($notes,'compared with layer '.$first->layer) and str_contains($notes,substr($last->metadata['commit'],0,8)));
	truthy(strlen($notes) <= Changelog::LIMIT);
	same('## '.$last->label().chr(10),substr($release->notes(Release::prepare($last->main()),Release::prepare($last->main())),0,strlen($last->label()) + 4));
});

test('sync : new layers , revisions , gaps and layers that TDLib has first are archived exactly once',function() : void {
	$api = 'Telegram/SourceFiles/mtproto/scheme/api.tl';
	$mtproto = 'Telegram/SourceFiles/mtproto/scheme/mtproto.tl';
	$schema = fn(int $layer,string ...$lines) : string => implode(chr(10),array('boolFalse#bc799737 = Bool;',...$lines)).chr(10).chr(10).'// LAYER '.$layer.chr(10);
	$desktop = upstream('tdesktop');
	$library = upstream('td');
	$android = upstream('android');
	push($android,array('README.md'=>'Telegram'.chr(10)),'first');
	$clones = array('telegramdesktop/tdesktop'=>$desktop->folder,'tdlib/td'=>$library->folder,'DrKLO/Telegram'=>$android->folder);
	$archive = new Archive(Suite::folder().DIRECTORY_SEPARATOR.'sync'.DIRECTORY_SEPARATOR.'schemas');
	$sync = fn() : array => array_map(fn(Snapshot $snapshot) : string => $snapshot->path,new Sync($archive,$clones,'2026-01-02T00:00:00+00:00')->run());
	push($library,array('td/telegram/Version.h'=>'constexpr int32 MTPROTO_LAYER = 300;','td/generate/scheme/telegram_api.tl'=>'boolFalse#bc799737 = Bool;'.chr(10)),'layer 300');
	push($desktop,array($api=>$schema(300),$mtproto=>'ping#7abe77ec ping_id:long = Pong;'.chr(10)),'layer 300');
	$early = push($desktop,array($api=>$schema(301,'one#00000001 = One;')),'layer 301');
	same(array('schemas/layers/300','schemas/layers/301'),$sync());
	same(array(),$sync());
	same(array('api.tl','mtproto.tl'),$archive->layers()[301]->names());
	same($early,$archive->layers()[301]->metadata['commit']);
	same($schema(301,'one#00000001 = One;'),$archive->layers()[301]->main());
	same(array(),$archive->verify());
	$amended = push($desktop,array($api=>$schema(301,'one#00000001 = One;','two#00000002 = Two;')),'on layer 301');
	same(array('schemas/layers/301/revisions/2'),$sync());
	same(array(),$sync());
	same(array($amended,2),array($archive->layers()[301]->metadata['commit'],$archive->layers()[301]->revision));
	same($schema(301,'one#00000001 = One;'),$archive->history(301)[0]->main());
	push($library,array('td/telegram/Version.h'=>'constexpr int32 MTPROTO_LAYER = 302;','td/generate/scheme/telegram_api.tl'=>'boolFalse#bc799737 = Bool;'.chr(10).'three#00000003 = Three;'.chr(10)),'layer 302');
	push($desktop,array($api=>$schema(303,'one#00000001 = One;','two#00000002 = Two;','four#00000004 = Four;')),'layer 303');
	same(array('schemas/layers/303'),$sync());
	same(array(),$sync());
	same(false,array_key_exists(302,$archive->layers()));
	push($library,array('td/telegram/Version.h'=>'constexpr int32 MTPROTO_LAYER = 304;','td/generate/scheme/telegram_api.tl'=>'boolFalse#bc799737 = Bool;'.chr(10).'five#00000005 = Five;'.chr(10)),'layer 304');
	same(array('schemas/layers/302','schemas/layers/304'),$sync());
	same(array(),$sync());
	same(array('tdlib/td','MTPROTO_LAYER = 302',array('telegram_api.tl')),array($archive->layers()[302]->repository,$archive->layers()[302]->metadata['evidence']['match'],$archive->layers()[302]->names()));
	same(array(304,'tdlib/td'),array($archive->latest()->layer,$archive->latest()->repository));
	same(303,$archive->latest('telegramdesktop/tdesktop')->layer);
	push($library,array('td/generate/scheme/telegram_api.tl'=>'boolFalse#bc799737 = Bool;'.chr(10).'five#00000005 = Five;'.chr(10).'six#00000006 = Six;'.chr(10)),'on layer 304');
	same(array('schemas/layers/304/revisions/2'),$sync());
	same(array(),$sync());
	push($desktop,array($api=>$schema(304,'five#00000005 = Five;')),'layer 304');
	same(array('schemas/layers/304/revisions/3'),$sync());
	same(array(),$sync());
	same(array('telegramdesktop/tdesktop',3,$schema(304,'five#00000005 = Five;')),array($archive->latest()->repository,$archive->latest()->revision,$archive->latest()->main()));
	same(array('tdlib/td','tdlib/td','telegramdesktop/tdesktop'),array_map(fn(Snapshot $snapshot) : string => $snapshot->repository,$archive->history(304)));
	push($library,array('td/generate/scheme/telegram_api.tl'=>'boolFalse#bc799737 = Bool;'.chr(10).'seven#00000007 = Seven;'.chr(10)),'on layer 304');
	same(array(),$sync());
	same(array(300,301,302,303,304),array_keys($archive->layers()));
	push($desktop,array($api=>'broken#zz = ;'.chr(10).'// LAYER 305'.chr(10)),'layer 305');
	$broken = new Sync($archive,$clones);
	same(array(),$broken->run());
	truthy(str_contains($broken->rejected[305] ?? strval(null),'Layer 305 of telegramdesktop/tdesktop') and str_contains($broken->rejected[305],'was rejected'));
	same(false,is_dir($archive->folder(305)));
	push($desktop,array($api=>$schema(305,'six#00000006 = Six;')),'on layer 305');
	same(array('schemas/layers/305'),$sync());
	same(array(),$sync());
	same(array(300,301,302,303,304,305),array_keys($archive->layers()));
	same(305,$archive->latest('telegramdesktop/tdesktop')->layer);
	same(array(),$archive->verify());
	same(9,count($archive->index()['layers']));
});

test('json : a JSON schema becomes the same declarations in TL',function() : void {
	$schema = array(
		'constructors'=>array(
			array('id'=>'-1132882121','predicate'=>'boolFalse','params'=>array(),'type'=>'Bool'),
			array('id'=>'481674261','predicate'=>'vector','params'=>array(),'type'=>'Vector t'),
			array('id'=>'245435213','predicate'=>'account.simBindState','params'=>array(array('name'=>'flags','type'=>'#'),array('name'=>'bound','type'=>'flags.0?true'),array('name'=>'until_date','type'=>'flags.3?int')),'type'=>'account.SimBindState')
		),
		'methods'=>array(
			array('id'=>'-878758099','method'=>'invokeAfterMsg','params'=>array(array('name'=>'msg_id','type'=>'long'),array('name'=>'query','type'=>'!X')),'type'=>'X'),
			array('id'=>'1978405606','method'=>'bots.getBotInfo','params'=>array(array('name'=>'lang_code','type'=>'string')),'type'=>'Vector<string>')
		)
	);
	$expected = implode(chr(10),array(
		'boolFalse#bc799737 = Bool;',
		'vector#1cb5c415 {t:Type} # [ t ] = Vector t;',
		'account.simBindState#ea10b4d flags:# bound:flags.0?true until_date:flags.3?int = account.SimBindState;',
		strval(null),
		'---functions---',
		strval(null),
		'invokeAfterMsg#cb9f372d {X:Type} msg_id:long query:!X = X;',
		'bots.getBotInfo#75ec12e6 lang_code:string = Vector<string>;'
	)).chr(10);
	same($expected,Json::convert(json_encode($schema)));
	$list = Changelog::declarations(array('1.json'=>$expected));
	same(array(array('boolFalse','account.simBindState'),array('invokeAfterMsg','bots.getBotInfo')),array(array_keys($list['constructors']),array_keys($list['methods'])));
	same('0ea10b4d',$list['constructors']['account.simBindState']['id']);
	throws(\RuntimeException::class,fn() : string => Json::convert('[]'),'no constructors and methods');
	throws(\RuntimeException::class,fn() : string => Json::convert(json_encode(array('constructors'=>array(array('predicate'=>'one')),'methods'=>array()))),'malformed predicate');
});

test('sync : a layer that only Telegram Android holds is archived once as JSON with the JSON of its neighbours',function() : void {
	$api = 'Telegram/SourceFiles/mtproto/scheme/api.tl';
	$tl = fn(int $layer,string ...$lines) : string => implode(chr(10),array('boolFalse#bc799737 = Bool;',...$lines)).chr(10).chr(10).'// LAYER '.$layer.chr(10);
	$json = fn(string ...$names) : string => json_encode(array('constructors'=>array_map(fn(string $name) : array => array('id'=>strval(crc32($name)),'predicate'=>$name,'params'=>array(),'type'=>ucfirst($name)),$names),'methods'=>array()));
	$file = fn(int $layer) : string => 'TMessagesProj_AppTests/tlscheme/'.$layer.'.json';
	$desktop = upstream('tdesktop');
	$library = upstream('td');
	$android = upstream('android');
	$clones = array('telegramdesktop/tdesktop'=>$desktop->folder,'tdlib/td'=>$library->folder,'DrKLO/Telegram'=>$android->folder);
	$archive = new Archive(Suite::folder().DIRECTORY_SEPARATOR.'android'.DIRECTORY_SEPARATOR.'schemas');
	$run = function() use($archive,$clones) : array {
		$sync = new Sync($archive,$clones,'2026-01-02T00:00:00+00:00');
		return array(array_map(fn(Snapshot $snapshot) : string => $snapshot->path,$sync->run()),array_map(fn(Snapshot $snapshot) : string => $snapshot->path,$sync->references),array_keys($sync->rejected));
	};
	push($library,array('td/telegram/Version.h'=>'constexpr int32 MTPROTO_LAYER = 300;','td/generate/scheme/telegram_api.tl'=>'boolFalse#bc799737 = Bool;'.chr(10)),'layer 300');
	push($desktop,array($api=>$tl(300,'one#00000001 = One;')),'layer 300');
	push($desktop,array($api=>$tl(302,'one#00000001 = One;','two#00000002 = Two;','three#00000003 = Three;')),'layer 302');
	$first = push($android,array($file(300)=>$json('one','legacy'),$file(301)=>$json('one','legacy','two'),$file(302)=>$json('one','legacy','two','three'),$file(303)=>$json('one','four')),'schemes');
	same(array(array('schemas/layers/300','schemas/layers/302'),array(),array()),$run());
	same(array(300,302),array_keys($archive->layers()));
	push($library,array('td/telegram/Version.h'=>'constexpr int32 MTPROTO_LAYER = 303;','td/generate/scheme/telegram_api.tl'=>'boolFalse#bc799737 = Bool;'.chr(10).'four#00000004 = Four;'.chr(10)),'layer 303');
	same(array(array('schemas/layers/301','schemas/layers/303'),array('schemas/references/300','schemas/references/302'),array()),$run());
	same(array(array(),array(),array()),$run());
	$layer = $archive->layers()[301];
	same(array('json','DrKLO/Telegram',$first,'301.json',array('301.json'),$json('one','legacy','two')),array($layer->format(),$layer->repository,$layer->metadata['commit'],$layer->metadata['evidence']['match'],$layer->names(),$layer->main()));
	same(array('tl','tdlib/td'),array($archive->layers()[303]->format(),$archive->layers()[303]->repository));
	same(array(300,302),array_keys($archive->references()));
	same(array(),$archive->unreferenced());
	same(array(),$archive->verify());
	$entries = array_column(new Changelog($archive)->build()['layers'],null,'layer');
	same(array('json','json',null,array('two')),array($entries[301]['format'],$entries[301]['compared'],$entries[301]['date'],array_column($entries[301]['changes']['constructors']['added'],'name')));
	same(array('tl','json','2026',array('three'),array()),array($entries[302]['format'],$entries[302]['compared'],substr($entries[302]['date'],0,4),array_column($entries[302]['changes']['constructors']['added'],'name'),$entries[302]['changes']['constructors']['removed']));
	same(array('tl','tl'),array($entries[300]['compared'],$entries[303]['compared']));
	$document = new Changelog($archive)->markdown(new Changelog($archive)->build());
	truthy(str_contains($document,'Layer 301 is only archived as the JSON schema that Telegram Android ships') and str_contains($document,'JSON schema of Telegram Android , [DrKLO/Telegram@'.substr($first,0,8).']'));
	push($android,array($file(301)=>$json('one','two'),$file(300)=>$json('one')),'schemes again');
	same(array(array(),array(),array()),$run());
	same($json('one','legacy','two'),$archive->layers()[301]->main());
	push($desktop,array($api=>$tl(305,'five#00000005 = Five;')),'layer 305');
	push($android,array($file(304)=>'{"constructors":[{"predicate":"broken"}],"methods":[]}'),'broken scheme');
	same(array(array('schemas/layers/305'),array(),array()),$run());
	push($library,array('td/telegram/Version.h'=>'constexpr int32 MTPROTO_LAYER = 306;','td/generate/scheme/telegram_api.tl'=>'boolFalse#bc799737 = Bool;'.chr(10).'six#00000006 = Six;'.chr(10)),'layer 306');
	same(array(array('schemas/layers/306'),array(),array(304)),$run());
	same(false,array_key_exists(304,$archive->layers()));
	push($android,array($file(304)=>$json('one','four','five')),'scheme 304');
	same(array(array('schemas/layers/304'),array('schemas/references/303'),array()),$run());
	same(array(array(),array(),array()),$run());
	same(array(array(300,302,303),array(305)),array(array_keys($archive->references()),$archive->unreferenced()));
	same(array(),$archive->verify());
	file_put_contents($archive->locate($archive->reference(300)).DIRECTORY_SEPARATOR.'300.json',$json('one'));
	truthy(in_array('schemas/references/300/300.json does not match its checksums',new Archive($archive->root)->verify(),true));
	$only = new Archive(Suite::folder().DIRECTORY_SEPARATOR.'only'.DIRECTORY_SEPARATOR.'schemas');
	list($metadata,$contents,$imported) = snapshot(7,array('7.json'=>$json('one')),'DrKLO/Telegram');
	$only->store($metadata + array('format'=>'json'),$contents,$imported);
	throws(\RuntimeException::class,fn() : array => new Release($only,dirname($only->root))->apply(),'can not be installed');
});

?>