<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

abstract class Search {
	public const int VERSION = 1;
	public const array KINDS = array('method','constructor','type','namespace','layer');

	static public function index(Catalog $catalog,Descriptions $descriptions,History $history) : string {
		$items = array();
		$append = function(int $code,Kind $kind,string $name,string $ids,string $type,string $words) use($catalog,$descriptions,& $items) : void {
			$position = strrpos($name,chr(46));
			$group = $catalog->group($kind,$name);
			$slug = $catalog->slug($kind,$name);
			$item = array($code,$name,$ids,$type,$descriptions->of($kind,$name),$words,$group === ($position === false ? Catalog::COMMON : substr($name,0,$position)) ? strval(null) : $group,$slug === $name ? strval(null) : $slug);
			while(end($item) === strval(null) and count($item) > 6):
				array_pop($item);
			endwhile;
			$items []= $item;
		};
		foreach(array(Kind::METHOD,Kind::CONSTRUCTOR) as $code => $kind):
			foreach($catalog->table($kind) as $name => $definition):
				$append($code,$kind,strval($name),implode(chr(32),array_map(fn(Definition $version) : string => $version->hex(),$definition->all())),$kind === Kind::METHOD ? $definition->result() : strval($definition->type),implode(chr(32),array_map(fn(Argument $argument) : string => $argument->name,array_filter($definition->arguments,fn(Argument $argument) : bool => $argument->presence() !== 'flags'))));
			endforeach;
		endforeach;
		foreach($catalog->types as $name => $constructors):
			$append(2,Kind::TYPE,strval($name),strval(null),strval(null),implode(chr(32),array_map(fn(Definition $constructor) : string => $constructor->name,$constructors)));
		endforeach;
		foreach($catalog->groups as $group => $kinds):
			$items []= array(3,strval($group),strval(null),strval(null),strval(null),implode(chr(32),array(count($kinds[Kind::METHOD->value]),count($kinds[Kind::CONSTRUCTOR->value]),count($kinds[Kind::TYPE->value]))));
		endforeach;
		foreach(array_reverse($history->layers,true) as $number => $layer):
			$items []= array(4,strval($number),strval(null),strval(null),strval($layer['date']),strval($history->total($number)));
		endforeach;
		return json_encode(array('version'=>self::VERSION,'layer'=>$catalog->layer(),'kinds'=>self::KINDS,'items'=>$items),JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
	}
	static public function schema(Catalog $catalog,string $source) : string {
		$sections = array('constructors'=>array(),'methods'=>array());
		foreach(array('constructors'=>$catalog->constructors,'methods'=>$catalog->methods) as $section => $table):
			foreach($table as $definition):
				foreach(array_reverse($definition->all()) as $version):
					if($version->source === $source):
						$entry = array('id'=>strval($version->signed()),($section === 'methods' ? 'method' : 'predicate')=>$version->name,'params'=>array_map(fn(Argument $argument) : array => array('name'=>$argument->name,'type'=>$argument->text),$version->arguments),'type'=>$version->result());
						if($version->layer > 0 and $version->layer !== $catalog->layer($source)):
							$entry['layer'] = $version->layer;
						endif;
						$sections[$section] []= array($version->declaration->line,$entry);
					endif;
				endforeach;
			endforeach;
			usort($sections[$section],fn(array $first,array $second) : int => $first[false] <=> $second[false]);
			$sections[$section] = array_column($sections[$section],1);
		endforeach;
		return json_encode(array('layer'=>$catalog->layer($source))+$sections,JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
	}
}

?>