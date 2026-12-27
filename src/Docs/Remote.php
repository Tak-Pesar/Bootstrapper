<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

final class Remote {
	private \Closure $fetch;

	public function __construct(private readonly string $url,? callable $fetch = null,private readonly int $timeout = 20,private readonly int $parallel = 8){
		$this->fetch = is_null($fetch) ? $this->download(...) : $fetch(...);
	}
	static public function extract(string $html) : array {
		$results = array('description'=>strval(null),'params'=>array(),'errors'=>array(),'constructors'=>array(),'access'=>null,'business'=>false);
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
		foreach($xpath->query('//h2 | //h3 | //h4') as $heading):
			$title = strtolower($text($heading));
			if(str_contains($title,'can use this method')):
				$results['access'] = match(true){
					str_contains($title,'only users') => 'users',
					str_contains($title,'only bots') => 'bots',
					default => 'both'
				};
			elseif(str_contains($title,'business connection')):
				$results['business'] = true;
			endif;
		endforeach;
		return $results;
	}
	public function address(Kind $kind,string $name) : string {
		return rtrim($this->url,chr(47)).chr(47).$kind->value.chr(47).$name;
	}
	public function targets(Catalog $catalog,Descriptions $descriptions,bool $all = false) : array {
		$layer = $catalog->layer();
		$targets = array();
		foreach(array(Kind::TYPE,Kind::CONSTRUCTOR,Kind::METHOD) as $kind):
			foreach($catalog->table($kind) as $name => $definition):
				$name = strval($name);
				$sources = array_map(fn(Definition $constructor) : string => $constructor->source,is_array($definition) ? $definition : array($definition));
				if(in_array($catalog->primary,$sources,true) === false):
					continue;
				elseif($all or ($descriptions->complete($kind,$name) === false and $descriptions->checked($kind,$name) < $layer)):
					$targets []= array($kind,$name);
				endif;
			endforeach;
		endforeach;
		return $targets;
	}
	public function refresh(Catalog $catalog,Descriptions $descriptions,bool $all = false,int $limit = 0,? callable $report = null) : array {
		$counts = array('fetched'=>0,'updated'=>0,'empty'=>0,'same'=>0,'failed'=>0);
		$targets = $this->targets($catalog,$descriptions,$all);
		$counts['pending'] = count($targets);
		foreach(array_chunk($limit > 0 ? array_slice($targets,0,$limit) : $targets,max(1,$this->parallel)) as $chunk):
			$pages = ($this->fetch)(array_map(fn(array $target) : string => $this->address(...$target),$chunk));
			foreach($chunk as list($kind,$name)):
				$html = $pages[$this->address($kind,$name)] ?? null;
				if(is_string($html) === false):
					$counts['failed']++;
					$status = 'failed';
				else:
					$counts['fetched']++;
					$status = $this->store($catalog,$descriptions,$kind,$name,self::extract($html));
					$counts[$status] = ($counts[$status] ?? 0) + 1;
					$descriptions->check($kind,$name,$catalog->layer());
				endif;
				if(is_null($report) === false):
					$report($kind,$name,$status);
				endif;
			endforeach;
		endforeach;
		$counts['pruned'] = $descriptions->prune($catalog);
		return $counts;
	}
	private function store(Catalog $catalog,Descriptions $descriptions,Kind $kind,string $name,array $info) : string {
		if($kind === Kind::TYPE):
			foreach($info['constructors'] as $constructor => $description):
				if($catalog->has(Kind::CONSTRUCTOR,$constructor) and $descriptions->has(Kind::CONSTRUCTOR,$constructor) === false and $description !== strval(null)):
					$descriptions->put(Kind::CONSTRUCTOR,$constructor,$description);
				endif;
			endforeach;
		endif;
		if($info['description'] === strval(null) and empty($info['params']) and empty($info['errors']) and is_null($info['access'])):
			return 'empty';
		endif;
		return $descriptions->merge($kind,$name,$info) ? 'updated' : 'same';
	}
	static public function page(? string $content,int $code) : ? string {
		return match(true){
			$code === 200 and is_string($content) => $content,
			$code === 404 or $code === 410 => strval(null),
			default => null
		};
	}
	private function download(array $urls) : array {
		$pages = array();
		if(function_exists('curl_multi_init') === false):
			$context = stream_context_create(array('http'=>array('timeout'=>$this->timeout,'follow_location'=>1,'ignore_errors'=>true,'user_agent'=>'Mozilla/5.0 ( compatible ; documentation builder )')));
			foreach($urls as $url):
				$http_response_header = array();
				$content = @file_get_contents($url,false,$context);
				$statuses = array_values(array_filter($http_response_header,fn(string $line) : bool => str_starts_with($line,'HTTP/')));
				$pages[$url] = self::page(is_string($content) ? $content : null,intval(substr(strval(strstr(strval(end($statuses)),chr(32))),1,3)));
			endforeach;
			return $pages;
		endif;
		$multi = curl_multi_init();
		$handles = array();
		foreach($urls as $url):
			$handle = curl_init($url);
			curl_setopt_array($handle,array(CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_MAXREDIRS=>3,CURLOPT_TIMEOUT=>$this->timeout,CURLOPT_CONNECTTIMEOUT=>$this->timeout,CURLOPT_ENCODING=>strval(null),CURLOPT_USERAGENT=>'Mozilla/5.0 ( compatible ; documentation builder )'));
			curl_multi_add_handle($multi,$handle);
			$handles[$url] = $handle;
		endforeach;
		do {
			$status = curl_multi_exec($multi,$running);
			if($running > 0):
				curl_multi_select($multi,1.0);
			endif;
		} while($running > 0 and $status === CURLM_OK);
		foreach($handles as $url => $handle):
			$content = curl_multi_getcontent($handle);
			$pages[$url] = self::page(is_string($content) ? $content : null,curl_errno($handle) === 0 ? intval(curl_getinfo($handle,CURLINFO_RESPONSE_CODE)) : 0);
			curl_multi_remove_handle($multi,$handle);
		endforeach;
		curl_multi_close($multi);
		return $pages;
	}
}

?>