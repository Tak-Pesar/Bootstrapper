<?php

declare(strict_types = 1);

error_reporting(E_ALL);

ini_set('display_errors','stderr');

ini_set('memory_limit','-1');

set_error_handler(fn(int $level,string $message,string $file,int $line) : bool => (error_reporting() & $level) ? throw new \ErrorException($message,0,$level,$file,$line) : false);

require dirname(__DIR__).DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'autoload.php';

use Tak\Liveproto\Tl\DocBuilder;

$options = getopt(strval(null),array('output:','base:','changelog:','check','help'));

if(array_key_exists('help',$options)):
	echo 'php docs/render.php [ --output=folder ] [ --base=/ ] [ --changelog=file ] [ --check ]',PHP_EOL;
	exit(0);
endif;

$check = array_key_exists('check',$options);

$started = hrtime(true);

try {
	$result = DocBuilder::start(output : $options['output'] ?? __DIR__,base : $options['base'] ?? chr(47),dry : $check,changelog : $options['changelog'] ?? null);
} catch(\Throwable $error){
	fwrite(STDERR,'The documentation was not built : '.$error->getMessage().' ( '.basename($error->getFile()).chr(58).$error->getLine().' )'.PHP_EOL);
	exit(1);
}

printf('%d pages , %d files , %d written , %d unchanged , %d removed , %.2f s'.PHP_EOL,$result['pages'],$result['files'],$result['written'],$result['unchanged'],$result['removed'],(hrtime(true) - $started) / 1e9);

echo 'digest ',$result['digest'],PHP_EOL;

if($check and $result['clean'] === false):
	fwrite(STDERR,'The documentation is out of date , run php docs/render.php'.PHP_EOL);
	exit(1);
endif;

exit(0);

?>