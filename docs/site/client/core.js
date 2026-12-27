const root = document.documentElement;
const base = document.body.getAttribute('data-base') || '/';
const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
const fallback = Object.keys(site.languages)[0];
let language = site.languages.hasOwnProperty(root.lang) ? root.lang : fallback;

function store(area,key,value){
	try {
		if(value === undefined){
			return area.getItem(key);
		}
		area.setItem(key,value);
	} catch(error){
		return null;
	}
	return value;
}

function escape(value){
	return String(value).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function icon(name,className){
	return '<svg class="icon icon-' + name + (className ? ' ' + className : '') + '" aria-hidden="true"><use href="' + base + 'assets/icons.svg#' + name + '"/></svg>';
}

function text(key,number){
	const value = site.locales[language][key] || site.locales[fallback][key] || key;
	return number === undefined || number === null ? value : value.replace('{n}',Number(number).toLocaleString('en-US'));
}

function translate(scope){
	scope.querySelectorAll('[data-t]').forEach((node) => {
		node.textContent = text(node.getAttribute('data-t'),node.getAttribute('data-n'));
	});
	for(const [attribute,name] of [['data-t-label','aria-label'],['data-t-placeholder','placeholder'],['data-t-title','title']]){
		scope.querySelectorAll('[' + attribute + ']').forEach((node) => node.setAttribute(name,text(node.getAttribute(attribute))));
	}
}

function address(kind,slug){
	if(kind === 'namespace'){
		return base + 'namespace/' + slug + '/';
	}
	return base + kind + '/' + slug + '/';
}

function qualified(name){
	const dot = name.lastIndexOf('.');
	return dot === -1 ? escape(name) : '<span class="h-space">' + escape(name.slice(0,dot + 1)) + '</span>' + escape(name.slice(dot + 1));
}
