function theme(){
	const meta = document.querySelector('meta[name="theme-color"]');
	const paint = () => {
		if(meta !== null){
			meta.setAttribute('content',getComputedStyle(root).getPropertyValue('--chrome').trim());
		}
	};
	const apply = (name) => {
		root.setAttribute('data-theme',name);
		document.querySelectorAll('[data-theme-toggle]').forEach((button) => button.setAttribute('aria-pressed',String(name === 'light')));
		paint();
	};
	apply(root.getAttribute('data-theme') === 'light' ? 'light' : 'dark');
	document.addEventListener('click',(event) => {
		if(event.target.closest('[data-theme-toggle]') !== null){
			const next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
			store(localStorage,'lp-theme',next);
			apply(next);
		}
	});
	window.addEventListener('storage',(event) => {
		if(event.key === 'lp-theme' && (event.newValue === 'light' || event.newValue === 'dark')){
			apply(event.newValue);
		}
	});
}

function languages(){
	const apply = (code) => {
		language = code;
		root.lang = code;
		root.dir = site.languages[code].direction;
		translate(document);
		document.querySelectorAll('[data-lang-short]').forEach((node) => {
			node.textContent = site.languages[code].label;
		});
		document.querySelectorAll('[data-lang]').forEach((button) => {
			button.classList.toggle('is-active',button.getAttribute('data-lang') === code);
		});
		root.classList.remove('is-translating');
		document.dispatchEvent(new CustomEvent('languagechange'));
	};
	apply(language);
	document.addEventListener('click',(event) => {
		const button = event.target.closest('[data-lang]');
		if(button !== null){
			store(localStorage,'lp-lang',button.getAttribute('data-lang'));
			apply(button.getAttribute('data-lang'));
		}
	});
	window.addEventListener('storage',(event) => {
		if(event.key === 'lp-lang' && site.languages.hasOwnProperty(event.newValue) && event.newValue !== language){
			apply(event.newValue);
		}
	});
}

function drawer(){
	const sidebar = document.getElementById('sidebar');
	const scrim = document.querySelector('.scrim');
	const openers = document.querySelectorAll('[data-drawer]');
	let last = null;
	const set = (open) => {
		if(root.classList.contains('drawer-open') === open){
			return;
		}
		root.classList.toggle('drawer-open',open);
		scrim.hidden = open === false;
		openers.forEach((button) => button.setAttribute('aria-expanded',String(open)));
		if(open){
			last = document.activeElement;
			sidebar.querySelector('[data-drawer-close]').focus({ preventScroll: true });
		} else if(last !== null){
			last.focus({ preventScroll: true });
			last = null;
		}
	};
	openers.forEach((button) => button.addEventListener('click',() => set(root.classList.contains('drawer-open') === false)));
	document.querySelectorAll('[data-drawer-close]').forEach((button) => button.addEventListener('click',() => set(false)));
	document.addEventListener('keydown',(event) => {
		if(event.key === 'Escape'){
			set(false);
		}
	});
	window.matchMedia('(min-width: 1024px)').addEventListener('change',() => set(false));
	return { close: () => set(false) };
}

function groups(){
	let saved = {};
	try {
		saved = JSON.parse(store(localStorage,'lp-groups') || '{}') || {};
	} catch(error){
		saved = {};
	}
	document.querySelectorAll('.group-toggle').forEach((button) => {
		const body = document.getElementById(button.getAttribute('aria-controls'));
		const key = button.getAttribute('data-group');
		const holder = button.closest('li');
		const set = (open) => {
			button.setAttribute('aria-expanded',String(open));
			holder.classList.toggle('is-collapsed',open === false);
			body.inert = open === false;
		};
		set(holder.querySelector('.is-active') !== null || saved[key] !== false);
		button.addEventListener('click',() => {
			const open = button.getAttribute('aria-expanded') !== 'true';
			set(open);
			saved[key] = open;
			store(localStorage,'lp-groups',JSON.stringify(saved));
		});
	});
	requestAnimationFrame(() => root.classList.add('is-ready'));
}

function menus(){
	document.querySelectorAll('[data-menu]').forEach((button) => {
		const menu = document.getElementById(button.getAttribute('data-menu'));
		const set = (open) => {
			menu.hidden = open === false;
			button.setAttribute('aria-expanded',String(open));
		};
		button.addEventListener('click',(event) => {
			event.stopPropagation();
			set(menu.hidden);
			if(menu.hidden === false){
				menu.querySelector('button, a').focus();
			}
		});
		document.addEventListener('click',() => set(false));
		document.addEventListener('keydown',(event) => {
			if(event.key === 'Escape' && menu.hidden === false){
				set(false);
				button.focus();
			}
		});
	});
}

function clip(value,button){
	const done = () => {
		const label = button.querySelector('[data-t="labels.copy"]');
		button.classList.add('is-copied');
		if(label !== null){
			label.textContent = text('labels.copied');
		}
		clearTimeout(button.timer);
		button.timer = setTimeout(() => {
			button.classList.remove('is-copied');
			if(label !== null){
				label.textContent = text('labels.copy');
			}
		},1600);
	};
	if(navigator.clipboard && window.isSecureContext){
		navigator.clipboard.writeText(value).then(done).catch(() => {});
		return;
	}
	const area = document.createElement('textarea');
	area.value = value;
	area.setAttribute('readonly','');
	area.style.position = 'fixed';
	area.style.opacity = '0';
	document.body.appendChild(area);
	area.select();
	try {
		document.execCommand('copy');
		done();
	} catch(error){
	}
	area.remove();
}

function source(code){
	return Array.from(code.querySelectorAll('.line')).map((row) => row.hasAttribute('data-raw') ? row.getAttribute('data-raw') : row.textContent.replace(/\s+/g,' ').trim()).join('\n');
}

function copies(){
	document.addEventListener('click',(event) => {
		const button = event.target.closest('[data-copy], [data-copy-text], [data-code-layout]');
		if(button === null){
			return;
		}
		if(button.hasAttribute('data-copy-text')){
			clip(button.getAttribute('data-copy-text'),button);
		} else if(button.hasAttribute('data-code-layout')){
			button.setAttribute('aria-pressed',String(button.closest('.code').classList.toggle('is-pretty')));
		} else {
			clip(source(button.closest('.code').querySelector('code')),button);
		}
	});
}

function contents(){
	const list = document.querySelector('.toc-list');
	const head = document.querySelector('.doc-head');
	if(list === null || head === null){
		return () => {};
	}
	const mobile = document.createElement('details');
	mobile.className = 'toc-mobile';
	mobile.innerHTML = '<summary>' + icon('list-tree') + '<span data-t="doc.toc">' + escape(text('doc.toc')) + '</span>' + icon('chevron-down','chevron') + '</summary>' + list.innerHTML;
	mobile.addEventListener('click',(event) => {
		if(event.target.closest('a') !== null){
			mobile.open = false;
		}
	});
	head.after(mobile);
	const pairs = Array.from(list.querySelectorAll('a')).map((link) => ({ link,heading: document.getElementById(decodeURIComponent(link.hash.slice(1))) })).filter((pair) => pair.heading !== null);
	if(pairs.length === 0){
		return () => {};
	}
	const area = document.querySelector('[data-scroll="toc"]');
	let current = null;
	let frame = 0;
	const update = () => {
		frame = 0;
		let active = pairs[0];
		for(const pair of pairs){
			if(pair.heading.getBoundingClientRect().top - 120 <= 0){
				active = pair;
			} else {
				break;
			}
		}
		if(window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4){
			active = pairs[pairs.length - 1];
		}
		if(active === current){
			return;
		}
		if(current !== null){
			current.link.classList.remove('is-active');
			current.link.removeAttribute('aria-current');
		}
		current = active;
		current.link.classList.add('is-active');
		current.link.setAttribute('aria-current','location');
		if(area !== null && area.scrollHeight > area.clientHeight){
			const box = current.link.getBoundingClientRect();
			const bounds = area.getBoundingClientRect();
			if(box.top < bounds.top + 40 || box.bottom > bounds.bottom - 40){
				area.scrollTop += box.top - bounds.top - bounds.height / 2;
			}
		}
	};
	const listen = () => {
		if(frame === 0){
			frame = requestAnimationFrame(update);
		}
	};
	window.addEventListener('scroll',listen,{ passive: true });
	update();
	return () => window.removeEventListener('scroll',listen);
}

function sieve(){
	const input = document.querySelector('[data-filter]');
	if(input === null){
		return;
	}
	const counter = document.querySelector('[data-filter-count]');
	const empty = document.querySelector('[data-filter-empty]');
	const rows = Array.from(document.querySelectorAll('#content .def-list > li, #content [data-filter-list] > li')).map((row) => ({ row,value: row.textContent.toLowerCase() }));
	const sections = Array.from(document.querySelectorAll('#content [data-filter-group]'));
	const extras = Array.from(document.querySelectorAll('#content .jumps'));
	const choices = Array.from(document.querySelectorAll('#content [data-filter-access]'));
	let access = 'all';
	let timer = 0;
	const apply = () => {
		const terms = input.value.toLowerCase().split(/\s+/).filter((term) => term !== '');
		const active = terms.length > 0 || access !== 'all';
		let shown = 0;
		for(const item of rows){
			const usable = item.row.getAttribute('data-access');
			const visible = terms.every((term) => item.value.indexOf(term) !== -1) && (access === 'all' || usable === 'both' || usable === access);
			item.row.hidden = visible === false;
			shown += visible ? 1 : 0;
		}
		for(const section of sections){
			section.hidden = active && section.querySelector('.def-list > li:not([hidden])') === null;
		}
		extras.forEach((extra) => {
			extra.hidden = active;
		});
		counter.textContent = active ? text('list.shown',shown) : '';
		empty.hidden = active === false || shown > 0;
	};
	choices.forEach((choice) => {
		choice.addEventListener('click',() => {
			access = choice.getAttribute('data-filter-access');
			choices.forEach((other) => other.setAttribute('aria-pressed',String(other === choice)));
			apply();
		});
	});
	input.addEventListener('input',() => {
		clearTimeout(timer);
		timer = setTimeout(apply,rows.length > 800 ? 90 : 0);
	});
	input.addEventListener('keydown',(event) => {
		if(event.key === 'Escape' && input.value !== ''){
			event.stopPropagation();
			input.value = '';
			apply();
		}
	});
}

function members(){
	const holder = document.querySelector('.sidebar .members');
	if(holder !== null){
		holder.remove();
	}
	const key = document.body.getAttribute('data-nav') || '';
	const item = key.indexOf('space:') === 0 ? document.querySelector('.sidebar .item[data-nav="' + key.replace(/"/g,'') + '"]') : null;
	if(item === null){
		return;
	}
	const space = key.slice(6);
	const path = decodeURIComponent(location.pathname);
	library().then((index) => {
		if(document.body.getAttribute('data-nav') !== key || document.querySelector('.sidebar .members') !== null){
			return;
		}
		const own = (entry) => entry.kind < 3 && entry.group === space;
		const lists = [[],[],[]];
		for(const entry of index){
			if(own(entry)){
				lists[entry.kind].push(entry);
			}
		}
		const order = [[0,'nav.methods'],[2,'nav.types'],[1,'nav.constructors']];
		let html = '';
		for(const [kind,label] of order){
			const entries = lists[kind].sort((first,second) => first.lower < second.lower ? -1 : 1);
			if(entries.length === 0){
				continue;
			}
			const title = '<p class="members-title"><span data-t="' + label + '">' + escape(text(label)) + '</span></p>';
			if(entries.length > (path.indexOf(base + site.kinds[kind] + '/') === 0 ? 420 : 140)){
				html += title + '<a class="member member-all" href="' + escape(address('namespace',space) + '#' + label.slice(4)) + '"><span data-t="doc.showall" data-n="' + entries.length + '">' + escape(text('doc.showall',entries.length)) + '</span></a>';
				continue;
			}
			html += title + entries.map((entry) => {
				const href = address(site.kinds[kind],entry.slug);
				return '<a class="member' + (href === path ? ' is-active' : '') + '" href="' + escape(href) + '">' + escape(entry.name.slice(entry.name.lastIndexOf('.') + 1)) + '</a>';
			}).join('');
		}
		if(html === ''){
			return;
		}
		const list = document.createElement('div');
		list.className = 'members';
		list.innerHTML = html;
		item.parentNode.appendChild(list);
		const active = list.querySelector('.is-active');
		const area = document.querySelector('[data-scroll="sidebar"]');
		if(active !== null && area !== null){
			const box = active.getBoundingClientRect();
			const frame = area.getBoundingClientRect();
			if(box.top < frame.top + 8 || box.bottom > frame.bottom - 8){
				area.scrollTop += box.top - frame.top - frame.height / 2;
			}
		}
	}).catch(() => {});
}

function marks(){
	const nav = document.body.getAttribute('data-nav');
	const tab = document.body.getAttribute('data-tab');
	document.querySelectorAll('.sidebar .item[data-nav], .tabs a[data-tab]').forEach((link) => {
		const active = link.hasAttribute('data-nav') ? link.getAttribute('data-nav') === nav : link.getAttribute('data-tab') === tab;
		link.classList.toggle('is-active',active);
		if(active){
			link.setAttribute('aria-current','page');
		} else {
			link.removeAttribute('aria-current');
		}
	});
}

function suggest(){
	const holder = document.querySelector('[data-suggest]');
	if(holder === null){
		return;
	}
	const parts = decodeURIComponent(location.pathname).slice(base.length).split('/').filter((part) => part !== '');
	const name = (parts[parts.length - 1] || '').replace(/\.(html|md)$/i,'');
	const kind = site.kinds.indexOf(parts[0]);
	if(name === ''){
		return;
	}
	library().then((index) => {
		const lower = name.toLowerCase();
		const exact = index.filter((entry) => entry.kind < 3 && (entry.lower === lower || entry.short === lower));
		const same = exact.filter((entry) => entry.kind === kind);
		const pick = same.length === 1 ? same[0] : (exact.length === 1 ? exact[0] : null);
		if(pick !== null && parts.length === 2){
			location.replace(address(site.kinds[pick.kind],pick.slug) + location.hash);
			return;
		}
		const found = exact.length > 0 ? exact : find(index,name,{}).results.slice(0,6).map((result) => result.entry).filter((entry) => entry.kind < 3);
		if(found.length === 0){
			return;
		}
		holder.querySelector('ul').innerHTML = found.slice(0,6).map((entry) => '<li><a class="def" href="' + escape(address(site.kinds[entry.kind],entry.slug)) + '"><span class="def-name">' + qualified(entry.name) + '</span><span class="def-desc">' + escape(entry.text) + '</span><span class="def-meta">' + escape(text('kind.' + site.kinds[entry.kind])) + '</span></a></li>').join('');
		holder.hidden = false;
	}).catch(() => {});
}

function router(panels){
	const cache = new Map();
	const bar = document.createElement('div');
	bar.className = 'progress';
	document.body.appendChild(bar);
	let current = location.pathname + location.search;
	let ticket = 0;
	let release = () => {};
	if('scrollRestoration' in history){
		history.scrollRestoration = 'manual';
	}
	const load = (path) => {
		if(cache.has(path) === false){
			if(cache.size > 48){
				cache.delete(cache.keys().next().value);
			}
			cache.set(path,fetch(path,{ credentials: 'same-origin' }).then((response) => {
				if(response.ok === false){
					throw new Error(String(response.status));
				}
				return response.text();
			}).catch((error) => {
				cache.delete(path);
				throw error;
			}));
		}
		return cache.get(path);
	};
	const local = (link) => link !== null && link.origin === location.origin && link.pathname.indexOf(base) === 0 && link.target !== '_blank' && link.hasAttribute('download') === false && /\.[a-z0-9]{2,5}$/i.test(link.pathname) === false;
	const settle = (hash,top) => {
		const target = hash.length > 1 ? document.getElementById(decodeURIComponent(hash.slice(1))) : null;
		if(target !== null){
			target.scrollIntoView();
		} else {
			window.scrollTo(0,top);
		}
	};
	const page = () => {
		release();
		translate(document.getElementById('content'));
		marks();
		release = contents();
		sieve();
		compare();
		members();
		suggest();
	};
	const swap = (html,url,top) => {
		const next = new DOMParser().parseFromString(html,'text/html');
		const main = next.getElementById('content');
		if(main === null){
			throw new Error('content');
		}
		const apply = () => {
			document.getElementById('content').replaceWith(document.adoptNode(main));
			document.title = next.title;
			for(const selector of ['meta[name="description"]','link[rel="canonical"]','meta[property="og:title"]','meta[property="og:description"]','meta[property="og:url"]']){
				const from = next.querySelector(selector);
				const to = document.querySelector(selector);
				if(from !== null && to !== null){
					to.setAttribute(from.hasAttribute('href') ? 'href' : 'content',from.getAttribute(from.hasAttribute('href') ? 'href' : 'content'));
				}
			}
			document.body.setAttribute('data-nav',next.body.getAttribute('data-nav') || '');
			document.body.setAttribute('data-tab',next.body.getAttribute('data-tab') || '');
			current = url.pathname + url.search;
			page();
			settle(url.hash,top);
		};
		if(document.startViewTransition && reduced.matches === false){
			document.startViewTransition(apply);
		} else {
			apply();
		}
	};
	const visit = (url,push,top) => {
		const number = ++ticket;
		bar.className = 'progress';
		void bar.offsetWidth;
		bar.classList.add('is-active');
		return load(url.pathname + url.search).then((html) => {
			if(number !== ticket){
				return;
			}
			if(push){
				history.replaceState({ top: window.scrollY },'');
				history.pushState({ top: 0 },'',url.href);
			}
			swap(html,url,top);
			bar.className = 'progress is-done';
		}).catch(() => {
			location.href = url.href;
		});
	};
	document.addEventListener('click',(event) => {
		const link = event.target.closest('a[href]');
		if(event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || local(link) === false){
			return;
		}
		const url = new URL(link.href);
		if(url.pathname + url.search === current){
			if(url.hash === ''){
				event.preventDefault();
				window.scrollTo({ top: 0,behavior: reduced.matches ? 'auto' : 'smooth' });
			}
			return;
		}
		event.preventDefault();
		panels.forEach((panel) => panel.close());
		visit(url,true,0);
	});
	window.addEventListener('popstate',(event) => {
		if(location.pathname + location.search === current){
			settle(location.hash,window.scrollY);
			return;
		}
		visit(new URL(location.href),false,event.state && event.state.top ? event.state.top : 0);
	});
	let timer = 0;
	const warm = (event) => {
		const link = event.target.closest ? event.target.closest('a[href]') : null;
		if(local(link) === false || link.pathname + link.search === current){
			return;
		}
		clearTimeout(timer);
		timer = setTimeout(() => load(link.pathname + link.search).catch(() => {}),event.type === 'touchstart' ? 0 : 70);
	};
	document.addEventListener('pointerover',warm,{ passive: true });
	document.addEventListener('touchstart',warm,{ passive: true });
	page();
	if(location.hash.length > 1 && location.hash.indexOf('#/') !== 0){
		settle(location.hash,0);
	}
}

function chrome(){
	const top = document.querySelector('[data-top]');
	let frame = 0;
	const update = () => {
		frame = 0;
		root.classList.toggle('is-scrolled',window.scrollY > 4);
		top.hidden = window.scrollY < 700;
	};
	window.addEventListener('scroll',() => {
		if(frame === 0){
			frame = requestAnimationFrame(update);
		}
	},{ passive: true });
	top.addEventListener('click',() => window.scrollTo({ top: 0,behavior: reduced.matches ? 'auto' : 'smooth' }));
	update();
	if(/Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent)){
		const label = () => document.querySelectorAll('[data-modifier]').forEach((node) => {
			node.textContent = '⌘';
		});
		label();
		new MutationObserver(label).observe(document.body,{ childList: true,subtree: true });
	}
	const area = document.querySelector('[data-scroll="sidebar"]');
	const saved = store(sessionStorage,'lp-sidebar');
	if(area !== null && saved !== null){
		area.scrollTop = Number(saved);
	}
	window.addEventListener('pagehide',() => store(sessionStorage,'lp-sidebar',String(area === null ? 0 : area.scrollTop)));
}

function ripples(){
	const hosts = '.button,.code-copy,.to-top,a.pill,.icon-button,.lang-button,.code-source,.search-esc,.group-toggle,a.item,.member,.tabs a,.lang-menu button,.toc-list a,.toc-mobile a,.toc-mobile summary,.more summary,.search-trigger,.search-item,.search-filter,.search-more,.card,.pager,.stat,.space,.ref,.fact,a.badge,.def,.layer-row,.hero-search';
	const events = ['pointerup','pointercancel','pointerleave'];
	const spawn = (host,x,y) => {
		const box = host.getBoundingClientRect();
		const left = x === null ? box.width / 2 : x - box.left;
		const top = y === null ? box.height / 2 : y - box.top;
		const size = Math.hypot(Math.max(left,box.width - left),Math.max(top,box.height - top)) * 2;
		let layer = host.querySelector(':scope > .ripples');
		if(layer === null){
			layer = document.createElement('i');
			layer.className = 'ripples';
			layer.setAttribute('aria-hidden','true');
			host.appendChild(layer);
		}
		const wave = document.createElement('i');
		wave.className = 'ripple';
		wave.style.width = size + 'px';
		wave.style.height = size + 'px';
		wave.style.left = (left - size / 2) + 'px';
		wave.style.top = (top - size / 2) + 'px';
		layer.appendChild(wave);
		return wave;
	};
	const fade = (wave) => {
		wave.classList.add('is-leaving');
		setTimeout(() => {
			const layer = wave.parentNode;
			wave.remove();
			if(layer !== null && layer.childElementCount === 0){
				layer.remove();
			}
		},300);
	};
	document.addEventListener('pointerdown',(event) => {
		const host = event.target.closest(hosts);
		if(host === null || host.disabled === true || reduced.matches || (event.pointerType === 'mouse' && event.button !== 0)){
			return;
		}
		const wave = spawn(host,event.clientX,event.clientY);
		const release = () => {
			events.forEach((name) => host.removeEventListener(name,release));
			setTimeout(() => fade(wave),160);
		};
		events.forEach((name) => host.addEventListener(name,release));
	},{ passive: true });
}

function modality(){
	window.addEventListener('pointerdown',() => root.classList.add('is-pointer'),{ passive: true });
	window.addEventListener('keydown',(event) => {
		if(event.key === 'Tab'){
			root.classList.remove('is-pointer');
		}
	});
}

document.body.insertAdjacentHTML('beforeend',site.tail);
theme();
languages();
const panels = [drawer(),finder()];
groups();
menus();
copies();
chrome();
modality();
ripples();
router(panels);
if('requestIdleCallback' in window){
	requestIdleCallback(() => library().catch(() => {}),{ timeout: 4000 });
} else {
	setTimeout(() => library().catch(() => {}),1500);
}
