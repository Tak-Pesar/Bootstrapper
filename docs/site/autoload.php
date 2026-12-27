<?php

declare(strict_types = 1);

$autoload = array_filter(array(getenv('TLAUTOLOAD') ?: null,dirname(__DIR__,2).'/vendor/autoload.php',dirname(__DIR__,4).'/autoload.php'),fn(? string $path) : bool => is_null($path) === false and is_file($path));

if(empty($autoload)):
	spl_autoload_register(function(string $class) : void {
		$file = dirname(__DIR__,2).DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.str_replace(chr(92),DIRECTORY_SEPARATOR,substr($class,strlen('Tak\\Liveproto\\'))).'.php';
		if(str_starts_with($class,'Tak\\Liveproto\\') and is_file($file)):
			require $file;
		endif;
	});
else:
	require current($autoload);
endif;

?>