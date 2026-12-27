const archive = { loading: null };

function changes(){
	if(archive.loading === null){
		archive.loading = fetch(base + 'layers/changes.json').then((response) => {
			if(response.ok === false){
				throw new Error('layer changes');
			}
			return response.json();
		}).then((payload) => payload.layers).catch((error) => {
			archive.loading = null;
			throw error;
		});
	}
	return archive.loading;
}

function tokens(value){
	return value.trim().split(/\s+/).filter((token) => token !== '');
}

function difference(before,after){
	const rows = before.length;
	const columns = after.length;
	const table = [];
	for(let row = 0;row <= rows;row++){
		table.push(new Array(columns + 1).fill(0));
	}
	for(let row = rows - 1;row >= 0;row--){
		for(let column = columns - 1;column >= 0;column--){
			table[row][column] = before[row] === after[column] ? table[row + 1][column + 1] + 1 : Math.max(table[row + 1][column],table[row][column + 1]);
		}
	}
	const removed = new Set();
	const added = new Set();
	let row = 0;
	let column = 0;
	while(row < rows && column < columns){
		if(before[row] === after[column]){
			row++;
			column++;
		} else if(table[row + 1][column] >= table[row][column + 1]){
			removed.add(row++);
		} else {
			added.add(column++);
		}
	}
	while(row < rows){
		removed.add(row++);
	}
	while(column < columns){
		added.add(column++);
	}
	return [removed,added];
}

function plain(value,marks,tag,head){
	let result = false;
	return tokens(value).map((token,index) => {
		const marked = marks !== undefined && marks.has(index);
		const wrap = (html) => marked ? '<' + tag + '>' + html + '</' + tag + '>' : html;
		const first = index === 0 ? /^([A-Za-z0-9_.]+)(#[0-9a-fA-F]+)?$/.exec(token) : null;
		if(first !== null){
			const id = first[2] === undefined ? '' : '<span class="tl-id">' + escape(first[2]) + '</span>';
			if(marked && head === true && id !== ''){
				return '<span class="tl-name">' + escape(first[1]) + '</span><' + tag + '>' + id + '</' + tag + '>';
			}
			return wrap('<span class="tl-name">' + escape(first[1]) + '</span>' + id);
		}
		if(token === '='){
			result = true;
			return wrap('<span class="tl-op">=</span>');
		}
		const pair = result ? null : /^([A-Za-z0-9_]+):(.+)$/.exec(token);
		if(pair !== null){
			return wrap('<span class="tl-param">' + escape(pair[1]) + '</span><span class="tl-op">:</span><span class="tl-var">' + escape(pair[2]) + '</span>');
		}
		return wrap('<span class="tl-var">' + escape(token) + '</span>');
	}).join(' ');
}

function label(value){
	return value.split(/[#\s]/)[0];
}

function between(layers,from,to){
	const maps = { methods: new Map(),constructors: new Map(),types: new Map() };
	const put = (map,name,before,after) => {
		const entry = map.get(name);
		if(entry === undefined){
			map.set(name,{ name,before,after });
		} else {
			entry.after = after;
		}
	};
	for(const layer of layers){
		if(layer.layer <= from || layer.layer > to){
			continue;
		}
		for(const section of ['methods','constructors']){
			layer[section].added.forEach((value) => put(maps[section],label(value),null,value));
			layer[section].removed.forEach((value) => put(maps[section],label(value),value,null));
			layer[section].changed.forEach((pair) => put(maps[section],label(pair[1]),pair[0],pair[1]));
		}
		layer.types.added.forEach((name) => put(maps.types,name,null,name));
		layer.types.removed.forEach((name) => put(maps.types,name,name,null));
	}
	const result = {};
	for(const section of Object.keys(maps)){
		const entries = Array.from(maps[section].values()).sort((first,second) => first.name.toLowerCase() < second.name.toLowerCase() ? -1 : 1);
		result[section] = {
			added: entries.filter((entry) => entry.before === null && entry.after !== null),
			changed: entries.filter((entry) => entry.before !== null && entry.after !== null && entry.before !== entry.after),
			removed: entries.filter((entry) => entry.before !== null && entry.after === null)
		};
	}
	return result;
}

function compare(){
	const holder = document.querySelector('#content [data-compare]');
	if(holder === null){
		return;
	}
	const form = document.querySelector('#content [data-compare-form]');
	const from = form.elements.from;
	const to = form.elements.to;
	const signs = { added: '+',changed: '~',removed: '−' };
	const icons = { added: 'plus',changed: 'pen-line',removed: 'minus' };
	const kinds = { methods: 0,constructors: 1,types: 2 };
	const notice = (key) => {
		holder.innerHTML = '<p class="notice">' + icon('info') + '<span data-t="' + key + '">' + escape(text(key)) + '</span></p>';
	};
	const item = (section,change,entry,links) => {
		const slug = links.get(kinds[section] + ' ' + entry.name);
		const name = slug === undefined ? '<span class="change-name" dir="ltr">' + qualified(entry.name) + '</span>' : '<a class="change-name" href="' + escape(address(site.kinds[kinds[section]],slug)) + '" dir="ltr">' + qualified(entry.name) + '</a>';
		if(section === 'types'){
			return '<li class="change">' + name + '</li>';
		}
		if(change !== 'changed'){
			return '<li class="change">' + name + '<pre class="change-code" dir="ltr"><code><span class="line">' + plain(entry.before === null ? entry.after : entry.before) + '</span></code></pre></li>';
		}
		const before = tokens(entry.before);
		const after = tokens(entry.after);
		const [removed,added] = difference(before,after);
		const head = removed.has(0) && added.has(0) && label(entry.before) === label(entry.after);
		return '<li class="change">' + name + '<pre class="change-code" dir="ltr"><code><span class="line line-removed">' + plain(entry.before,removed,'del',head) + '</span><span class="line line-added">' + plain(entry.after,added,'ins',head) + '</span></code></pre></li>';
	};
	const show = (layers,links) => {
		const numbers = [Number(from.value),Number(to.value)].sort((first,second) => first - second);
		if(numbers[0] === numbers[1]){
			notice('compare.pick');
			return;
		}
		from.value = String(numbers[0]);
		to.value = String(numbers[1]);
		const result = between(layers,numbers[0],numbers[1]);
		let summary = '';
		let body = '';
		for(const section of Object.keys(result)){
			let chips = '';
			let blocks = '';
			for(const change of Object.keys(signs)){
				const entries = result[section][change];
				if(entries.length === 0){
					continue;
				}
				chips += '<b class="delta delta-' + change + '" dir="ltr">' + signs[change] + entries.length.toLocaleString('en-US') + '</b>';
				blocks += [
					'<h3 class="change-title change-' + change + '">' + icon(icons[change]) + '<span data-t="layers.' + change + '">' + escape(text('layers.' + change)) + '</span><span class="count" dir="ltr">' + entries.length.toLocaleString('en-US') + '</span></h3>',
					'<ul class="changes' + (section === 'types' ? ' changes-types' : '') + ' changes-' + change + '">' + entries.map((entry) => item(section,change,entry,links)).join('') + '</ul>'
				].join('');
			}
			if(blocks !== ''){
				summary += '<a class="layer-count" href="#' + section + '"><span data-t="nav.' + section + '">' + escape(text('nav.' + section)) + '</span>' + chips + '</a>';
				body += '<section id="' + section + '"><h2><span data-t="nav.' + section + '">' + escape(text('nav.' + section)) + '</span></h2>' + blocks + '</section>';
			}
		}
		if(body === ''){
			notice('compare.same');
		} else {
			holder.innerHTML = '<p class="compare-summary"><span class="pill pill-soft" dir="ltr">Layer ' + numbers[0] + '</span>' + icon('arrow-right','flip') + '<span class="pill pill-version" dir="ltr">Layer ' + numbers[1] + '</span><span class="layer-counts">' + summary + '</span></p>' + body;
		}
		const url = base + 'compare/?from=' + numbers[0] + '&to=' + numbers[1];
		if(location.pathname === base + 'compare/' && location.pathname + location.search !== url){
			history.replaceState(history.state,'',url + location.hash);
		}
	};
	const run = () => {
		Promise.all([changes(),library().catch(() => [])]).then(([layers,index]) => {
			const links = new Map();
			for(const entry of index){
				if(entry.kind < 3){
					links.set(entry.kind + ' ' + entry.name,entry.slug);
				}
			}
			show(layers,links);
		}).catch(() => notice('compare.failed'));
	};
	const query = new URLSearchParams(location.search);
	for(const field of [from,to]){
		const value = query.get(field.name);
		if(value !== null && Array.from(field.options).some((option) => option.value === value)){
			field.value = value;
		}
	}
	form.addEventListener('submit',(event) => {
		event.preventDefault();
		run();
	});
	from.addEventListener('change',run);
	to.addEventListener('change',run);
	run();
}
