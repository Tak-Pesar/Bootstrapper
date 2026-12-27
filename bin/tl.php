<?php

declare(strict_types = 1);

use Tak\Liveproto\Compiler\Compiler;

use Tak\Liveproto\Compiler\Parser;

use Tak\Liveproto\Compiler\Analyzer;

use Tak\Liveproto\Compiler\Emitter;

use Tak\Liveproto\Compiler\Combinator;

use Tak\Liveproto\Compiler\SyntaxError;

use Tak\Liveproto\Compiler\SemanticError;

use Tak\Liveproto\Compiler\Ast\Declaration;

use Tak\Liveproto\Tl\Schema;

$autoload = array_filter(array(getenv('TLAUTOLOAD') ?: null,dirname(__DIR__).'/vendor/autoload.php',dirname(__DIR__,3).'/autoload.php'),fn(? string $path) : bool => is_null($path) === false and is_file($path));

if(empty($autoload)):
	fwrite(STDERR,'The composer autoloader was not found , run composer install'.PHP_EOL);
	exit(2);
endif;

require current($autoload);

$arguments = array_slice($argv,1);

$options = array_filter($arguments,fn(string $argument) : bool => str_starts_with($argument,'--'));

$sources = array_values(array_diff_key($arguments,$options));

$command = array_shift($sources);

$output = null;

foreach($options as $option):
	if(str_starts_with($option,'--output=') and strlen($option) > 9):
		$output = substr($option,9);
	else:
		fwrite(STDERR,'Unknown option '.$option.PHP_EOL);
		exit(2);
	endif;
endforeach;

try {
	switch($command):
		case 'check':
			$contents = Compiler::read(empty($sources) ? Compiler::sources() : $sources);
			$program = Analyzer::check(...Compiler::parse($contents));
			$artifact = Emitter::emit($program,Compiler::fingerprint($contents));
			foreach($program->sources as list($source,$layer)):
				$combinators = array_filter($program->combinators,fn(Combinator $combinator) : bool => $combinator->source === $source);
				$functions = count(array_filter($combinators,fn(Combinator $combinator) : bool => $combinator->function));
				echo $source,' : layer ',$layer,' , ',count($combinators) - $functions,' constructors , ',$functions,' functions',PHP_EOL;
			endforeach;
			foreach($program->notices as $notice):
				echo 'notice : ',$notice,PHP_EOL;
			endforeach;
			echo 'The schema is valid , ',strlen($artifact),' bytes',PHP_EOL;
			break;
		case 'build':
			$output ??= Schema::path();
			echo Compiler::build($output,$sources) ? 'The schema was compiled to ' : 'The schema is up to date in ',$output,PHP_EOL;
			break;
		case 'format':
			foreach(Compiler::parse(Compiler::read(empty($sources) ? Compiler::sources() : $sources)) as $document):
				echo implode(array_map(fn(Declaration $declaration) : string => $declaration->format().PHP_EOL,$document->declarations));
			endforeach;
			break;
		default:
			fwrite(STDERR,implode(PHP_EOL,array(
				'php bin/tl.php check [ sources ]',
				'php bin/tl.php build [ --output=schema.bin ] [ sources ]',
				'php bin/tl.php format [ sources ]'
			)).PHP_EOL);
			exit(2);
	endswitch;
} catch(SyntaxError $error){
	fwrite(STDERR,$error->getMessage().PHP_EOL);
	exit(1);
} catch(SemanticError $error){
	fwrite(STDERR,$error->getMessage().PHP_EOL.count($error->problems).' problems'.PHP_EOL);
	exit(1);
} catch(\RuntimeException | \InvalidArgumentException | \OverflowException $error){
	fwrite(STDERR,$error->getMessage().PHP_EOL);
	exit(1);
}

?>