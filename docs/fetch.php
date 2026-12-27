<?php

declare(strict_types = 1);

error_reporting(E_ALL);

ini_set('display_errors','stderr');

ini_set('memory_limit','-1');

set_error_handler(fn(int $level,string $message,string $file,int $line) : bool => (error_reporting() & $level) ? throw new \ErrorException($message,0,$level,$file,$line) : false);

require dirname(__DIR__).DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'autoload.php';

use Tak\Liveproto\Tl\DocBuilder;

use Tak\Liveproto\Docs\Kind;

$options = getopt(strval(null),array('all','limit:','quiet','help'));

if(array_key_exists('help',$options)):
	echo 'php docs/fetch.php [ --all ] [ --limit=number ] [ --quiet ]',PHP_EOL;
	exit(0);
endif;

try {
	$counts = DocBuilder::describe(all : array_key_exists('all',$options),limit : intval($options['limit'] ?? 0),report : array_key_exists('quiet',$options) ? null : function(Kind $kind,string $name,string $status) : void {
		printf('%-8s%s %s'.PHP_EOL,$status,$kind->value,$name);
	});
} catch(\Throwable $error){
	fwrite(STDERR,'The descriptions were not refreshed : '.$error->getMessage().' ( '.basename($error->getFile()).chr(58).$error->getLine().' )'.PHP_EOL);
	exit(1);
}

printf('%d pending , %d fetched , %d updated , %d empty , %d failed , %d pruned , %s'.PHP_EOL,$counts['pending'],$counts['fetched'],$counts['updated'],$counts['empty'],$counts['failed'],$counts['pruned'],$counts['written'] ? 'saved' : 'unchanged');

exit(0);

?>