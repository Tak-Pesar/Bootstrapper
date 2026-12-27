<?php

return array(
	'site'=>array(
		'title'=>'Telegram TL schema reference',
		'description'=>'Every raw method , constructor and type of the Telegram TL schema , searchable and cross referenced',
		'slogan'=>'Build. Integrate. Scale.'
	),
	'nav'=>array(
		'home'=>'Overview',
		'methods'=>'Methods',
		'types'=>'Types',
		'constructors'=>'Constructors',
		'layers'=>'Layers',
		'core'=>'Core types',
		'schema'=>'Schema files',
		'browse'=>'Browse',
		'spaces'=>'Namespaces',
		'docs'=>'LiveProto Docs',
		'menu'=>'Open navigation',
		'close'=>'Close',
		'main'=>'Main navigation',
		'sidebar'=>'Schema navigation',
		'language'=>'Change language',
		'theme'=>'Switch between dark and light theme',
		'github'=>'Bootstrapper on GitHub',
		'skip'=>'Skip to content',
		'breadcrumbs'=>'Breadcrumbs',
		'top'=>'Back to top',
		'members'=>'Show the definitions of this namespace'
	),
	'kind'=>array(
		'method'=>'Method',
		'constructor'=>'Constructor',
		'type'=>'Type',
		'namespace'=>'Namespace',
		'compare'=>'Comparison',
		'layer'=>'Layer'
	),
	'schema'=>array(
		'api'=>'API',
		'mtproto'=>'MTProto',
		'secret'=>'Secret chats'
	),
	'count'=>array(
		'methods'=>'{n} methods',
		'types'=>'{n} types',
		'constructors'=>'{n} constructors'
	),
	'list'=>array(
		'methods'=>'{n} methods that can be invoked , grouped by namespace',
		'types'=>'{n} boxed types , grouped by namespace and family',
		'constructors'=>'{n} constructors , grouped by namespace and the family of their type',
		'filter'=>'Filter this page',
		'empty'=>'Nothing on this page matches the filter',
		'other'=>'Other',
		'shown'=>'{n} shown'
	),
	'space'=>array(
		'description'=>'Methods , types and constructors of the {name} namespace'
	),
	'doc'=>array(
		'toc'=>'On this page',
		'signature'=>'Signature',
		'parameters'=>'Parameters',
		'result'=>'Result',
		'type'=>'Type',
		'errors'=>'Possible errors',
		'constructors'=>'Constructors',
		'versions'=>'Earlier versions',
		'usage'=>'Used by',
		'returned'=>'Returned by',
		'accepted'=>'Accepted by',
		'contained'=>'Contained in',
		'related'=>'Related',
		'history'=>'Layer history',
		'since'=>'Since layer {n}',
		'possible'=>'Constructors that can be returned',
		'siblings'=>'Other constructors of this type',
		'nodescription'=>'No description is available for this definition yet',
		'showall'=>'Show all {n}',
		'id'=>'ID',
		'name'=>'Name',
		'official'=>'Telegram docs',
		'previous'=>'Previous',
		'next'=>'Next'
	),
	'access'=>array(
		'title'=>'Who can use the method',
		'users'=>'Accounts only',
		'bots'=>'Bots only',
		'both'=>'Accounts and bots',
		'business'=>'Business connection',
		'filter'=>array(
			'all'=>'All',
			'users'=>'Accounts',
			'bots'=>'Bots'
		)
	),
	'param'=>array(
		'name'=>'Name',
		'type'=>'Type',
		'presence'=>'Presence',
		'description'=>'Description',
		'required'=>'Required',
		'optional'=>'Optional',
		'switch'=>'Flag',
		'flags'=>'Bit field'
	),
	'error'=>array(
		'code'=>'Code',
		'name'=>'Error'
	),
	'labels'=>array(
		'copy'=>'Copy',
		'copied'=>'Copied',
		'layout'=>'Switch between one line and one parameter per line'
	),
	'home'=>array(
		'eyebrow'=>'Telegram TL schema',
		'title'=>'Every raw TL definition. One search away.',
		'lead'=>'Methods , constructors and types of the Telegram API , MTProto and secret chats schemas , generated straight from the schema files',
		'search'=>'Search {n} definitions',
		'layer'=>'Layer',
		'latest'=>'Latest layer',
		'methods'=>'Functions you can invoke on the API',
		'types'=>'Boxed types and the constructors behind them',
		'constructors'=>'Every object the API sends or accepts',
		'core'=>'Builtin types and how they are serialized',
		'layers'=>'What changed from one layer to the next',
		'schema'=>'Download the original .tl and JSON files'
	),
	'core'=>array(
		'lead'=>'Builtin types of the TL language that every other definition is made of',
		'types'=>'Builtin types',
		'builtins'=>'Builtin declarations',
		'declared'=>'Declarations of the schema files that describe the builtin types themselves',
		'uses'=>'Uses',
		'flags'=>'32 bit field , every conditional parameter names the bit that tells if it is present',
		'int'=>'32 bit signed integer , little endian',
		'long'=>'64 bit signed integer , little endian',
		'double'=>'64 bit floating point number , IEEE 754',
		'int128'=>'128 bit number , 16 raw bytes',
		'int256'=>'256 bit number , 32 raw bytes',
		'int512'=>'512 bit number , 64 raw bytes',
		'string'=>'Text , prefixed with its length and padded to a multiple of 4 bytes',
		'bytes'=>'Raw bytes , serialized exactly like string',
		'true'=>'A value without any bytes , it only exists as a bit of a bit field',
		'vector'=>'List of values : the vector id , the number of items as int and then the items',
		'Object'=>'Any boxed value , its constructor id tells which one it is'
	),
	'files'=>array(
		'lead'=>'The original schema files this website is generated from , byte for byte',
		'file'=>'File',
		'schema'=>'Schema',
		'declarations'=>'Declarations',
		'bytes'=>'Bytes',
		'json'=>'The same definitions as JSON , in the format of the official TL schema'
	),
	'layers'=>array(
		'title'=>'Layer changelog',
		'lead'=>'What was added , changed and removed in every layer of the Telegram TL schema',
		'description'=>'Methods , constructors and types that were added , changed and removed in layer {n}',
		'archived'=>'{n} archived layers',
		'none'=>'The layer archive has not been generated yet , the changelog appears here as soon as it exists',
		'missing'=>'These layers are not available from any official source :',
		'same'=>'No schema changes',
		'client'=>'The previous layer was archived from another official client , so a few of these differences belong to the client and not to the layer :',
		'json'=>'Layer {n} is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema',
		'since'=>'Compared with layer {n}',
		'added'=>'Added',
		'changed'=>'Changed',
		'removed'=>'Removed',
		'date'=>'Date',
		'source'=>'Source',
		'files'=>'Files'
	),
	'compare'=>array(
		'title'=>'Compare layers',
		'lead'=>'Pick any two layers and see every method , constructor and type that was added , changed or removed between them',
		'from'=>'From',
		'to'=>'To',
		'go'=>'Compare',
		'other'=>'Compare with another layer',
		'loading'=>'Loading the layers ...',
		'failed'=>'The layers could not be loaded , check your connection and try again',
		'pick'=>'Pick two different layers',
		'same'=>'These two layers have the same schema',
		'script'=>'The comparison needs JavaScript'
	),
	'missing'=>array(
		'title'=>'This is not the page you are looking for',
		'text'=>'The definition may have been removed in a newer layer , or the address is misspelled',
		'suggest'=>'Did you mean',
		'home'=>'Back to overview'
	),
	'footer'=>array(
		'made'=>'Made by'
	),
	'search'=>array(
		'placeholder'=>'Search the schema...',
		'label'=>'Search the schema',
		'all'=>'All',
		'results'=>'{n} results',
		'recent'=>'Recently opened',
		'suggestions'=>'Try one of these',
		'empty'=>'No results for',
		'hint'=>'Try a method name , a constructor id like #fef48f62 or a word of the description',
		'loading'=>'Loading the search index...',
		'failed'=>'The search index could not be loaded',
		'navigate'=>'to navigate',
		'open'=>'to open',
		'complete'=>'to complete',
		'dismiss'=>'to close',
		'clear'=>'Clear',
		'more'=>'Show all {n}',
		'layer'=>'Layer {n}',
		'changes'=>'{n} changes'
	)
);

?>