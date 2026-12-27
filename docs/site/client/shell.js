function shell(languages,kinds,base,html){
	const root = document.documentElement;
	const codes = Object.keys(languages);
	let theme = 'dark';
	let language = codes[0];
	try {
		const stored = localStorage.getItem('lp-theme');
		if(stored === 'light' || stored === 'dark'){
			theme = stored;
		}
		const asked = new URLSearchParams(location.search).get('lang');
		const chosen = codes.indexOf(asked) === -1 ? localStorage.getItem('lp-lang') : asked;
		if(codes.indexOf(chosen) !== -1){
			language = chosen;
			localStorage.setItem('lp-lang',chosen);
		}
	} catch(error){
		language = codes[0];
	}
	root.setAttribute('data-theme',theme);
	if(language !== codes[0]){
		root.lang = language;
		root.dir = languages[language];
		root.classList.add('is-translating');
		setTimeout(() => root.classList.remove('is-translating'),2000);
	}
	if(location.hash.indexOf('#/') === 0){
		const parts = location.hash.slice(2).split('?')[0].replace(/\.md$/i,'').replace(/^\/+|\/+$/g,'').split('/');
		const lists = { home: '',README: '' };
		kinds.forEach((kind) => {
			lists[kind] = kind + 's/';
		});
		if(parts.length === 1 && lists.hasOwnProperty(parts[0])){
			location.replace(base + lists[parts[0]]);
		} else if(parts.length === 2 && kinds.indexOf(parts[0]) !== -1 && /^[A-Za-z0-9_.]+$/.test(parts[1])){
			location.replace(base + parts[0] + '/' + parts[1] + '/');
		}
	}
	document.body.insertAdjacentHTML('afterbegin',html);
	const nav = document.body.getAttribute('data-nav');
	const tab = document.body.getAttribute('data-tab');
	document.body.querySelectorAll('.item[data-nav],.tabs a[data-tab]').forEach((link) => {
		if(link.getAttribute('data-nav') === nav || (tab && link.getAttribute('data-tab') === tab)){
			link.classList.add('is-active');
			link.setAttribute('aria-current','page');
		}
	});
}
