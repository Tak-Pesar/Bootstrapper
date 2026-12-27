const catalog = { index: null,loading: null };

function library(){
	if(catalog.loading === null){
		catalog.loading = fetch(base + 'search/index.json').then((response) => {
			if(response.ok === false){
				throw new Error('search index');
			}
			return response.json();
		}).then((payload) => {
			catalog.index = prepare(payload);
			return catalog.index;
		}).catch((error) => {
			catalog.loading = null;
			throw error;
		});
	}
	return catalog.loading;
}

function remember(entry){
	let recent = [];
	try {
		recent = JSON.parse(store(localStorage,'lp-recent') || '[]') || [];
	} catch(error){
		recent = [];
	}
	recent = recent.filter((item) => Array.isArray(item) && (item[0] !== entry.kind || item[1] !== entry.name));
	recent.unshift([entry.kind,entry.name]);
	store(localStorage,'lp-recent',JSON.stringify(recent.slice(0,8)));
}

function finder(){
	const glyphs = ['braces','shapes','box','package','history'];
	let panel = null;
	let input = null;
	let body = null;
	let bar = null;
	let ghost = null;
	let kind = null;
	let active = -1;
	let options = [];
	const link = (entry) => address(site.kinds[entry.kind],entry.kind === 4 ? entry.name : entry.slug);
	const title = (entry,terms) => entry.kind === 4 ? escape(text('search.layer').replace('{n}',entry.name)) : mark(entry.name,terms);
	const detail = (entry,terms) => {
		if(entry.kind === 3){
			const counts = entry.params.trim().split(' ');
			return escape([text('count.methods',counts[0]),text('count.constructors',counts[1]),text('count.types',counts[2])].join(' , '));
		}
		if(entry.kind === 4){
			return escape([entry.text,text('search.changes',entry.params.trim())].filter((part) => part !== '').join(' , '));
		}
		const parameter = terms.find((term) => entry.lower.indexOf(term) === -1 && entry.params.indexOf(' ' + term) !== -1);
		if(parameter !== undefined && entry.kind < 2){
			const names = entry.params.trim().split(' ');
			return names.map((name) => name.startsWith(parameter) ? '<mark>' + escape(name) + '</mark>' : escape(name)).slice(Math.max(0,names.findIndex((name) => name.startsWith(parameter)) - 2)).join(' ');
		}
		return escape(entry.text);
	};
	const meta = (entry) => entry.kind === 0 ? entry.type : (entry.kind === 1 ? '#' + entry.ids[0] : (entry.kind === 2 ? String(entry.params.trim().split(' ').length) : ''));
	const row = (entry,terms) => [
		'<a class="search-item search-kind-' + site.kinds[entry.kind] + '" role="option" aria-selected="false" href="' + escape(link(entry)) + '" data-name="' + escape(entry.name) + '" data-kind="' + entry.kind + '">',
		'<span class="search-icon">' + icon(glyphs[entry.kind]) + '</span>',
		'<span class="search-copy"><span class="search-title">' + title(entry,terms) + '</span><span class="search-text">' + detail(entry,terms) + '</span></span>',
		'<span class="search-meta">' + escape(meta(entry)) + '</span>',
		'<span class="search-enter">' + icon('corner-down-left') + '</span>',
		'</a>'
	].join('');
	const heading = (label,count,action) => '<div class="search-heading"><span>' + escape(label) + (count === null ? '' : ' <span class="search-count">' + Number(count).toLocaleString('en-US') + '</span>') + '</span>' + (action || '') + '</div>';
	const select = (position,scroll) => {
		options.forEach((option,index) => {
			option.classList.toggle('is-active',index === position);
			option.setAttribute('aria-selected',String(index === position));
		});
		active = position;
		const current = options[position];
		if(current !== undefined && scroll){
			current.scrollIntoView({ block: 'nearest' });
		}
		const name = current === undefined ? '' : current.getAttribute('data-name');
		const typed = input.value.trim();
		ghost.innerHTML = current !== undefined && typed !== '' && current.getAttribute('data-kind') !== '4' && name.toLowerCase() !== parse(typed).value.toLowerCase() ? '<kbd>Tab</kbd>' + escape(name) : '';
	};
	const filters = (counts,total) => {
		const labels = [text('search.all'),text('nav.methods'),text('nav.constructors'),text('nav.types'),text('nav.spaces'),text('nav.layers')];
		const values = [null,0,1,2,3,4];
		bar.innerHTML = values.map((value,position) => '<button class="search-filter" type="button" data-kind="' + (value === null ? '' : value) + '" aria-pressed="' + String(kind === value) + '">' + escape(labels[position]) + (counts === null ? '' : '<b>' + Number(value === null ? total : counts[value]).toLocaleString('en-US') + '</b>') + '</button>').join('');
	};
	const idle = () => {
		let recent = [];
		try {
			recent = JSON.parse(store(localStorage,'lp-recent') || '[]') || [];
		} catch(error){
			recent = [];
		}
		const lookup = (pairs) => pairs.map((pair) => catalog.index.find((entry) => entry.kind === pair[0] && entry.name === pair[1])).filter((entry) => entry !== undefined && (kind === null || entry.kind === kind));
		const seen = lookup(recent);
		const offered = lookup(site.starters).filter((entry) => seen.indexOf(entry) === -1);
		let html = '';
		if(seen.length > 0){
			html += heading(text('search.recent'),null,'<button type="button" data-search-clear>' + escape(text('search.clear')) + '</button>') + seen.map((entry) => row(entry,[])).join('');
		}
		if(offered.length > 0){
			html += heading(text('search.suggestions'),null) + offered.map((entry) => row(entry,[])).join('');
		}
		body.innerHTML = html;
		filters(null,0);
	};
	const render = () => {
		if(catalog.index === null){
			return;
		}
		const value = input.value;
		const request = parse(value);
		if(request.terms.length === 0){
			idle();
		} else {
			const found = find(catalog.index,value,{ kind });
			const chosen = kind === null ? request.kind : kind;
			filters(found.counts,found.total);
			if(chosen !== null && kind === null){
				bar.querySelectorAll('.search-filter').forEach((button) => button.setAttribute('aria-pressed',String(button.getAttribute('data-kind') === String(chosen))));
			}
			if(found.results.length === 0){
				body.innerHTML = '<div class="search-empty"><p>' + escape(text('search.empty')) + ' <strong>' + escape(value.trim()) + '</strong></p><p>' + escape(text('search.hint')) + '</p></div>';
			} else if(chosen !== null){
				body.innerHTML = heading(text('search.results',found.results.length),null) + found.results.slice(0,80).map((result) => row(result.entry,found.terms)).join('');
			} else {
				const groups = [];
				for(const result of found.results){
					let group = groups.find((candidate) => candidate.kind === result.entry.kind);
					if(group === undefined){
						group = { kind: result.entry.kind,results: [] };
						groups.push(group);
					}
					group.results.push(result);
				}
				const names = [text('nav.methods'),text('nav.constructors'),text('nav.types'),text('nav.spaces'),text('nav.layers')];
				const size = groups.length === 1 ? 40 : 6;
				body.innerHTML = groups.map((group) => heading(names[group.kind],group.results.length) + group.results.slice(0,size).map((result) => row(result.entry,found.terms)).join('') + (group.results.length > size ? '<button class="search-more" type="button" data-kind="' + group.kind + '">' + escape(text('search.more',group.results.length)) + '</button>' : '')).join('');
			}
		}
		body.scrollTop = 0;
		options = Array.from(body.querySelectorAll('.search-item'));
		select(options.length > 0 && request.terms.length > 0 ? 0 : -1,false);
	};
	const choose = (value) => {
		kind = value;
		render();
		input.focus();
	};
	const build = () => {
		panel = document.createElement('div');
		panel.className = 'search';
		panel.id = 'search';
		panel.hidden = true;
		panel.setAttribute('role','dialog');
		panel.setAttribute('aria-modal','true');
		panel.innerHTML = [
			'<div class="search-backdrop" data-search-close></div>',
			'<div class="search-panel">',
			'<div class="search-field">',
			icon('search'),
			'<input id="search-input" type="search" autocomplete="off" autocapitalize="off" autocorrect="off" spellcheck="false" role="combobox" aria-expanded="true" aria-controls="search-results" aria-autocomplete="list" dir="ltr" data-t-placeholder="search.placeholder" data-t-label="search.label">',
			'<span class="search-ghost" aria-hidden="true"></span>',
			'<button class="search-esc" type="button" data-search-close data-t-label="nav.close"><kbd dir="ltr">Esc</kbd></button>',
			'</div>',
			'<div class="search-filters" role="toolbar"></div>',
			'<div class="search-body" id="search-results" role="listbox"></div>',
			'<div class="search-foot" aria-hidden="true">',
			'<span><kbd>' + icon('arrow-up') + '</kbd><kbd>' + icon('arrow-down') + '</kbd><span data-t="search.navigate"></span></span>',
			'<span><kbd>' + icon('corner-down-left') + '</kbd><span data-t="search.open"></span></span>',
			'<span><kbd dir="ltr">Tab</kbd><span data-t="search.complete"></span></span>',
			'<span><kbd dir="ltr">esc</kbd><span data-t="search.dismiss"></span></span>',
			'</div>',
			'</div>'
		].join('');
		document.body.appendChild(panel);
		translate(panel);
		panel.setAttribute('aria-label',text('search.label'));
		input = panel.querySelector('input');
		body = panel.querySelector('.search-body');
		bar = panel.querySelector('.search-filters');
		ghost = panel.querySelector('.search-ghost');
		input.addEventListener('input',render);
		input.addEventListener('keydown',(event) => {
			if(event.key === 'ArrowDown' || event.key === 'ArrowUp'){
				event.preventDefault();
				if(options.length > 0){
					select((active + (event.key === 'ArrowDown' ? 1 : -1) + options.length) % options.length,true);
				}
			} else if(event.key === 'Enter'){
				event.preventDefault();
				const current = options[active] || options[0];
				if(current !== undefined){
					if(event.ctrlKey || event.metaKey){
						window.open(current.href,'_blank','noopener');
					} else {
						current.click();
					}
				}
			} else if(event.key === 'Tab' && event.shiftKey === false && ghost.textContent !== ''){
				event.preventDefault();
				input.value = options[active].getAttribute('data-name');
				render();
			} else if(event.altKey && /^[1-6]$/.test(event.key)){
				event.preventDefault();
				choose([null,0,1,2,3,4][Number(event.key) - 1]);
			}
		});
		panel.addEventListener('click',(event) => {
			const filter = event.target.closest('.search-filter, .search-more');
			if(filter !== null){
				choose(filter.getAttribute('data-kind') === '' ? null : Number(filter.getAttribute('data-kind')));
				return;
			}
			if(event.target.closest('[data-search-clear]') !== null){
				store(localStorage,'lp-recent','[]');
				render();
				return;
			}
			if(event.target.closest('[data-search-close]') !== null){
				close();
				return;
			}
			const option = event.target.closest('.search-item');
			if(option !== null){
				remember({ kind: Number(option.getAttribute('data-kind')),name: option.getAttribute('data-name') });
				if(event.ctrlKey === false && event.metaKey === false && event.shiftKey === false){
					close();
				}
			}
		});
		body.addEventListener('pointermove',(event) => {
			const option = event.target.closest('.search-item');
			const position = option === null ? -1 : options.indexOf(option);
			if(position !== -1 && position !== active){
				select(position,false);
			}
		});
	};
	let opener = null;
	const open = (value) => {
		if(panel === null){
			build();
		}
		if(panel.hidden){
			opener = document.activeElement;
			panel.hidden = false;
			root.classList.add('search-open');
		}
		if(typeof value === 'string'){
			input.value = value;
		}
		input.focus();
		input.select();
		if(catalog.index === null){
			body.innerHTML = '<p class="search-note">' + escape(text('search.loading')) + '</p>';
			library().then(render).catch(() => {
				body.innerHTML = '<p class="search-note">' + escape(text('search.failed')) + '</p>';
			});
		} else {
			render();
		}
	};
	const close = () => {
		if(panel === null || panel.hidden){
			return;
		}
		panel.hidden = true;
		root.classList.remove('search-open');
		if(opener !== null && document.contains(opener)){
			opener.focus({ preventScroll: true });
		}
		opener = null;
	};
	document.addEventListener('click',(event) => {
		if(event.target.closest('[data-search]') !== null){
			open();
		}
	});
	document.addEventListener('keydown',(event) => {
		const typing = /^(INPUT|TEXTAREA|SELECT)$/.test(event.target.tagName) || event.target.isContentEditable;
		if((event.key === 'k' || event.key === 'K') && (event.ctrlKey || event.metaKey) && event.altKey === false){
			event.preventDefault();
			if(panel !== null && panel.hidden === false){
				close();
			} else {
				open();
			}
		} else if(event.key === '/' && typing === false && event.ctrlKey === false && event.metaKey === false){
			event.preventDefault();
			open();
		} else if(event.key === 'Escape' && panel !== null && panel.hidden === false){
			event.preventDefault();
			close();
		}
	});
	document.addEventListener('languagechange',() => {
		if(panel !== null){
			translate(panel);
			panel.setAttribute('aria-label',text('search.label'));
			if(panel.hidden === false){
				render();
			}
		}
	});
	return { open,close };
}
