<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tests;

error_reporting(E_ALL);

ini_set('display_errors','1');

ini_set('memory_limit','-1');

set_error_handler(fn(int $level,string $message,string $file,int $line) : bool => (error_reporting() & $level) ? throw new \ErrorException($message,0,$level,$file,$line) : false);

$autoload = array_filter(array(getenv('TLAUTOLOAD') ?: null,__DIR__.'/vendor/autoload.php',dirname(__DIR__).'/vendor/autoload.php',dirname(__DIR__,3).'/autoload.php'),fn(? string $path) : bool => is_null($path) === false and is_file($path));

if(empty($autoload)):
	spl_autoload_register(function(string $class) : void {
		$file = dirname(__DIR__).DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.str_replace(chr(92),DIRECTORY_SEPARATOR,substr($class,strlen('Tak\\Liveproto\\'))).'.php';
		if(str_starts_with($class,'Tak\\Liveproto\\') and is_file($file)):
			require $file;
		endif;
	});
else:
	require current($autoload);
endif;

require __DIR__.DIRECTORY_SEPARATOR.'Support.php';

foreach(glob(__DIR__.DIRECTORY_SEPARATOR.'*Test.php') as $file):
	require $file;
endforeach;

$filter = $argv[1] ?? null;

$counts = array('passed'=>0,'failed'=>0,'skipped'=>0);

$started = hrtime(true);

foreach(Suite::$tests as $name => $callback):
	if(is_null($filter) === false and stripos($name,$filter) === false):
		continue;
	endif;
	$time = hrtime(true);
	try {
		$callback();
		$status = 'passed';
		$detail = null;
	} catch(Skipped $error){
		$status = 'skipped';
		$detail = $error->getMessage();
	} catch(\Throwable $error){
		$status = 'failed';
		$frame = array_find($error->getTrace(),fn(array $frame) : bool => str_ends_with($frame['file'] ?? strval(null),'Test.php')) ?? array('file'=>$error->getFile(),'line'=>$error->getLine());
		$detail = ($error instanceof Failed ? strval(null) : get_class($error).' : ').$error->getMessage().chr(10).'    at '.basename($frame['file']).chr(58).$frame['line'];
	}
	$counts[$status]++;
	printf('%-8s%s ( %.1f ms )'.PHP_EOL,$status,$name,(hrtime(true) - $time) / 1e6);
	if(is_null($detail) === false):
		echo str_repeat(chr(32),4),$detail,PHP_EOL;
	endif;
endforeach;

printf(PHP_EOL.'%d passed , %d failed , %d skipped , %d assertions , %.2f s , %.1f MB'.PHP_EOL,$counts['passed'],$counts['failed'],$counts['skipped'],Suite::$assertions,(hrtime(true) - $started) / 1e9,memory_get_peak_usage() / 1048576);

exit($counts['failed'] > 0 ? 1 : 0);

?>