<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tools;

error_reporting(E_ALL);

ini_set('display_errors','1');

ini_set('memory_limit','-1');

set_error_handler(fn(int $level,string $message,string $file,int $line) : bool => (error_reporting() & $level) ? throw new \ErrorException($message,0,$level,$file,$line) : false);

require dirname(__DIR__).DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'autoload.php';

function output(array $values) : void {
	$file = getenv('GITHUB_OUTPUT');
	foreach($values as $name => $value):
		$line = $name.chr(61).(is_bool($value) ? var_export($value,true) : strval($value));
		fwrite(STDERR,$line.PHP_EOL);
		if(is_string($file) and strlen($file) > 0):
			file_put_contents($file,$line.PHP_EOL,FILE_APPEND);
		endif;
	endforeach;
}

$options = array();

$arguments = array();

foreach(array_slice($argv,2) as $argument):
	if(str_starts_with($argument,'--')):
		list($name,$value) = array_pad(explode(chr(61),substr($argument,2),2),2,true);
		$options[$name] = $value;
	else:
		$arguments []= $argument;
	endif;
endforeach;

$archive = new Archive(is_string($options['archive'] ?? null) ? $options['archive'] : null);

$release = new Release($archive,is_string($options['root'] ?? null) ? $options['root'] : null);

try {
	switch($argv[1] ?? 'status'):
		case 'status':
			$layers = $archive->layers();
			echo 'Archived layers : ',count($layers),empty($layers) ? strval(null) : ' , from layer '.array_key_first($layers).' to layer '.array_key_last($layers),PHP_EOL;
			echo 'Snapshots : ',count($archive->snapshots()),PHP_EOL;
			echo 'Missing layers : ',implode(' , ',$archive->missing()) ?: 'none',PHP_EOL;
			echo 'Installed layer : ',$release->layer() ?? 'unknown',PHP_EOL;
			break;
		case 'sync':
			$clones = array_filter(array('telegramdesktop/tdesktop'=>$options['tdesktop'] ?? null,'tdlib/td'=>$options['tdlib'] ?? null,'DrKLO/Telegram'=>$options['android'] ?? null),is_string(...));
			$sync = new Sync($archive,$clones,is_string($options['imported'] ?? null) ? $options['imported'] : null);
			$added = $sync->run();
			foreach($added as $snapshot):
				echo 'Archived ',$snapshot->label(),' from ',$snapshot->repository,chr(64),substr($snapshot->metadata['commit'],0,8),' into ',$snapshot->path,PHP_EOL;
			endforeach;
			foreach($sync->references as $snapshot):
				echo 'Stored the JSON schema of layer ',$snapshot->layer,' from ',$snapshot->repository,chr(64),substr($snapshot->metadata['commit'],0,8),' into ',$snapshot->path,PHP_EOL;
			endforeach;
			echo empty($added) ? 'The archive is up to date , the latest layer is '.($archive->latest()?->layer ?? 'none').PHP_EOL : strval(null);
			fwrite(STDERR,implode(PHP_EOL,$sync->rejected).(empty($sync->rejected) ? strval(null) : PHP_EOL));
			output(array('added'=>implode(chr(44),array_map(fn(Snapshot $snapshot) : string => $snapshot->layer.($snapshot->revision > 1 ? chr(46).$snapshot->revision : strval(null)),$added)),'rejected'=>implode(chr(44),array_keys($sync->rejected))));
			break;
		case 'verify':
			$problems = $archive->verify();
			if(is_file($archive->root.DIRECTORY_SEPARATOR.'changelog.json') and new Changelog($archive)->current() === false):
				$problems []= basename($archive->root).'/changelog.json or '.basename($archive->root).'/CHANGELOG.md is out of date';
			endif;
			if(file_exists(dirname($archive->root).DIRECTORY_SEPARATOR.'.git')):
				$git = new Git(dirname($archive->root));
				$folders = array(basename($archive->root).'/layers',basename($archive->root).'/references');
				foreach($git->lines('status','--porcelain','--untracked-files=all','--no-renames','--',...$folders) as $line):
					if(in_array(substr($line,0,2),array('??','A '),true) === false):
						$problems []= 'The archived file '.substr($line,3).' was changed , snapshots are immutable';
					endif;
				endforeach;
				if(is_string($options['base'] ?? null)):
					foreach($git->lines('diff','--name-status','--no-renames',$options['base'],'HEAD','--',...$folders) as $line):
						if(str_starts_with($line,'A') === false):
							$problems []= 'The archived file '.substr($line,2).' was changed since '.$options['base'].' , snapshots are immutable';
						endif;
					endforeach;
				endif;
			endif;
			if(empty($problems) === false):
				fwrite(STDERR,implode(PHP_EOL,$problems).PHP_EOL);
				exit(1);
			endif;
			echo count($archive->snapshots()),' snapshots of ',count($archive->layers()),' layers verified',empty($archive->references()) ? strval(null) : ' , '.count($archive->references()).' JSON references',PHP_EOL;
			break;
		case 'apply':
			$result = $release->apply();
			echo $result['changed'] ? $result['snapshot']->label().' of '.$result['snapshot']->repository.' passed the compiler and was written to '.Release::TARGET.(is_null($result['from']) ? strval(null) : ' , the installed layer was '.$result['from']) : Release::TARGET.' already holds '.$result['snapshot']->label().' of '.$result['snapshot']->repository,PHP_EOL;
			output(array('changed'=>$result['changed'],'layer'=>$result['layer'],'revision'=>$result['snapshot']->revision,'from'=>strval($result['from']),'label'=>$result['snapshot']->label(),'source'=>$result['snapshot']->repository));
			break;
		case 'changelog':
			echo new Changelog($archive)->write() ? 'The changelog was written' : 'The changelog is up to date',PHP_EOL;
			break;
		case 'plan':
			$plan = $release->plan(new Git($release->root));
			output($plan);
			break;
		case 'notes':
			count($arguments) === 2 || throw new \InvalidArgumentException('Usage : php tools/run.php notes <from> <to>');
			$git = new Git($release->root);
			echo $release->notes(...array_map(fn(string $reference) : string => $git->run('show',$reference.chr(58).Release::TARGET),$arguments));
			break;
		default:
			fwrite(STDERR,'Usage : php tools/run.php status | sync | verify | apply | changelog | plan | notes <from> <to>'.PHP_EOL);
			exit(2);
	endswitch;
} catch(\Throwable $error){
	fwrite(STDERR,get_class($error).' : '.$error->getMessage().PHP_EOL);
	exit(1);
}

?>