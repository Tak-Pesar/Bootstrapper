<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

final class Remote {
	public const string URL = 'https://core.telegram.org';

	private \Closure $fetch;

	public function __construct(? callable $fetch = null,private readonly int $timeout = 15){
		$this->fetch = is_null($fetch) ? $this->download(...) : $fetch(...);
	}
	static public function address(Kind $kind,string $name) : string {
		return self::URL.chr(47).$kind->value.chr(47).$name;
	}
	static public function extract(string $html) : array {
		$results = array('description'=>strval(null),'params'=>array(),'errors'=>array(),'constructors'=>array());
		if(trim($html) === strval(null)):
			return $results;
		endif;
		$document = new \DOMDocument();
		$previous = libxml_use_internal_errors(true);
		$document->loadHTML('<?xml encoding="UTF-8">'.$html);
		libxml_clear_errors();
		libxml_use_internal_errors($previous);
		$xpath = new \DOMXPath($document);
		$text = fn(mixed $node) : string => trim(preg_replace('~\s+~u',chr(32),strval($node instanceof \DOMNode ? $node->textContent : $node)));
		$results['description'] = $text($xpath->evaluate('string(//div[@id="dev_page_content"]/p[1])'));
		$rows = function(string $title) use($xpath,$text) : \Generator {
			foreach($xpath->query('//h3[normalize-space(.)="'.$title.'"]/following-sibling::table[1]//tr') as $row):
				if($row instanceof \DOMElement):
					$cells = array_map($text,iterator_to_array($row->getElementsByTagName('td'),false));
					if(empty($cells) === false):
						yield $cells;
					endif;
				endif;
			endforeach;
		};
		foreach($rows('Parameters') as $cells):
			if(count($cells) === 3 and $cells[0] !== strval(null)):
				$results['params'][$cells[0]] = $cells[2];
			endif;
		endforeach;
		foreach($rows('Possible errors') as $cells):
			if(count($cells) === 3 and is_numeric($cells[0]) and $cells[1] !== strval(null)):
				$results['errors'] []= array('code'=>intval($cells[0]),'name'=>$cells[1],'description'=>$cells[2]);
			endif;
		endforeach;
		foreach($rows('Constructors') as $cells):
			if(count($cells) === 2 and $cells[0] !== strval(null)):
				$results['constructors'][$cells[0]] = $cells[1];
			endif;
		endforeach;
		return $results;
	}
	public function refresh(Catalog $catalog,Descriptions $descriptions,bool $all = false,int $limit = 0,? callable $report = null) : array {
		$counts = array('fetched'=>0,'updated'=>0,'empty'=>0,'failed'=>0,'skipped'=>0,'pruned'=>$descriptions->prune($catalog));
		$source = $catalog->primary;
		$targets = array();
		foreach(array(Kind::TYPE,Kind::CONSTRUCTOR,Kind::METHOD) as $kind):
			foreach($catalog->table($kind) as $name => $definition):
				if($kind !== Kind::TYPE and $definition->source !== $source):
					continue;
				elseif($kind === Kind::TYPE and array_all($definition,fn(Definition $constructor) : bool => $constructor->source !== $source)):
					continue;
				elseif($all === false and $descriptions->has($kind,strval($name))):
					$counts['skipped']++;
				else:
					$targets []= array($kind,strval($name));
				endif;
			endforeach;
		endforeach;
		foreach($limit > 0 ? array_slice($targets,0,$limit) : $targets as list($kind,$name)):
			$html = ($this->fetch)(self::address($kind,$name));
			if(is_string($html) === false):
				$counts['failed']++;
				$status = 'failed';
			else:
				$counts['fetched']++;
				$info = self::extract($html);
				if($info['description'] === strval(null) and empty($info['params']) and empty($info['errors'])):
					$counts['empty']++;
					$status = 'empty';
				else:
					$before = $descriptions->entry($kind,$name);
					$descriptions->put($kind,$name,$info['description'],$info['params'],$info['errors']);
					$status = $before === $descriptions->entry($kind,$name) ? 'same' : 'updated';
					$counts['updated'] += intval($status === 'updated');
				endif;
				if($kind === Kind::TYPE):
					foreach($info['constructors'] as $constructor => $description):
						if($catalog->has(Kind::CONSTRUCTOR,$constructor) and $descriptions->has(Kind::CONSTRUCTOR,$constructor) === false and $description !== strval(null)):
							$descriptions->put(Kind::CONSTRUCTOR,$constructor,$description);
						endif;
					endforeach;
				endif;
			endif;
			if(is_null($report) === false):
				$report($kind,$name,$status);
			endif;
		endforeach;
		return $counts;
	}
	private function download(string $url) : ? string {
		$context = stream_context_create(array('http'=>array('timeout'=>$this->timeout,'ignore_errors'=>false,'follow_location'=>1,'user_agent'=>'Mozilla/5.0 ( compatible ; documentation builder )')));
		$content = @file_get_contents($url,false,$context);
		return is_string($content) ? $content : null;
	}
}

?>