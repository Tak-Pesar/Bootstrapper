<?php

declare(strict_types = 1);

return array(
	'name'=>'LiveProto TL',
	'repository'=>'https://github.com/TakNone/Bootstrapper',
	'documents'=>'https://docs.liveproto.dev',
	'telegram'=>'https://core.telegram.org',
	'author'=>array('name'=>'TakNone','url'=>'https://TakNone.t.me'),
	'locales'=>array(
		'en'=>array('label'=>'EN','name'=>'English','direction'=>'ltr'),
		'fa'=>array('label'=>'FA','name'=>'فارسی','direction'=>'rtl')
	),
	'styles'=>array('tokens.css','base.css','layout.css','search.css','reference.css','interact.css'),
	'scripts'=>array('core.js','engine.js','search.js','compare.js','app.js'),
	'shell'=>'shell.js',
	'images'=>array('logo-1-sprout-plane.svg'=>'logo.svg','logo-2-leaf-bubble.svg'=>'leaf.svg','badge.svg'=>'badge.svg','touch.png'=>'touch.png','favicon.ico'=>'favicon.ico'),
	'preload'=>array('inter-latin-wght-normal.woff2','jetbrains-mono-latin-wght-normal.woff2'),
	'fonts'=>array(
		'inter-latin-wght-normal.woff2'=>array('Inter Variable','100 900','U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD'),
		'inter-latin-ext-wght-normal.woff2'=>array('Inter Variable','100 900','U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF'),
		'jetbrains-mono-latin-wght-normal.woff2'=>array('JetBrains Mono Variable','100 800','U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD'),
		'vazirmatn-arabic-wght-normal.woff2'=>array('Vazirmatn Variable','100 900','U+0600-06FF, U+0750-077F, U+0870-088E, U+0890-0891, U+0897-08E1, U+08E3-08FF, U+200C-200E, U+2010-2011, U+204F, U+2E41, U+FB50-FDFF, U+FE70-FE74, U+FE76-FEFC')
	)
);

?>