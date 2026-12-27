function humps(name){
	const short = name.slice(name.lastIndexOf('.') + 1);
	return (short.match(/[A-Z]+(?![a-z])|[A-Z]?[a-z]+|[0-9]+/g) || [short]).map((word) => word.toLowerCase());
}

function prepare(payload){
	return payload.items.map((item) => {
		const name = item[1];
		const lower = name.toLowerCase();
		const dot = lower.lastIndexOf('.');
		const words = humps(name);
		return {
			kind: item[0],
			name,
			lower,
			short: lower.slice(dot + 1),
			space: dot === -1 ? '' : lower.slice(0,dot),
			words,
			initials: words.map((word) => word[0]).join(''),
			full: (dot === -1 ? '' : lower[0]) + words.map((word) => word[0]).join(''),
			ids: item[2] === '' ? [] : item[2].split(' '),
			type: item[3],
			typeLower: item[3].toLowerCase(),
			text: item[4],
			textLower: ' ' + item[4].toLowerCase(),
			params: ' ' + item[5].toLowerCase() + ' ',
			group: item[6] || (dot === -1 ? 'global' : name.slice(0,dot)),
			slug: item[7] || name
		};
	});
}

function parse(input){
	let value = String(input).trim();
	let kind = null;
	const prefix = /^(methods?|constructors?|types?|namespaces?|layers?|[mctnl])\s*:\s*/i.exec(value);
	if(prefix !== null){
		kind = 'mctnl'.indexOf(prefix[1][0].toLowerCase());
		value = value.slice(prefix[0].length);
	}
	const terms = Array.from(new Set(value.toLowerCase().split(/[\s,]+/).filter((term) => term !== '')));
	return { kind,terms,value };
}

function identifier(term){
	let match = /^(?:#|0x)([0-9a-f]{1,8})$/.exec(term);
	if(match !== null){
		return { hex: match[1],strict: true };
	}
	match = /^-?[0-9]{5,10}$/.exec(term);
	if(match !== null){
		const number = Number(term);
		if(number >= -2147483648 && number <= 4294967295){
			return { hex: ((number < 0 ? number + 4294967296 : number) >>> 0).toString(16).padStart(8,'0'),strict: false,exact: true };
		}
	}
	match = /^[0-9a-f]{5,8}$/.exec(term);
	if(match !== null){
		return { hex: term,strict: false };
	}
	return null;
}

function distance(first,second,limit){
	const rows = first.length;
	const columns = second.length;
	if(Math.abs(rows - columns) > limit){
		return limit + 1;
	}
	let previous = null;
	let current = [];
	for(let column = 0;column <= columns;column++){
		current.push(column);
	}
	for(let row = 1;row <= rows;row++){
		const next = [row];
		let best = row;
		for(let column = 1;column <= columns;column++){
			const cost = first[row - 1] === second[column - 1] ? 0 : 1;
			let value = Math.min(current[column] + 1,next[column - 1] + 1,current[column - 1] + cost);
			if(previous !== null && row > 1 && column > 1 && first[row - 1] === second[column - 2] && first[row - 2] === second[column - 1]){
				value = Math.min(value,previous[column - 2] + 1);
			}
			next.push(value);
			best = Math.min(best,value);
		}
		if(best > limit){
			return limit + 1;
		}
		previous = current;
		current = next;
	}
	return current[columns];
}

function sequence(term,value){
	let best = 0;
	let start = value.indexOf(term[0]);
	while(start !== -1){
		let from = start + 1;
		let last = start;
		let found = true;
		for(let position = 1;position < term.length;position++){
			const at = value.indexOf(term[position],from);
			if(at === -1){
				found = false;
				break;
			}
			last = at;
			from = at + 1;
		}
		if(found === false){
			break;
		}
		best = Math.max(best,term.length / (last - start + 1));
		start = value.indexOf(term[0],start + 1);
	}
	return best;
}

function rate(entry,term){
	if(entry.lower === term){
		return 1000;
	}
	if(entry.short === term){
		return 940;
	}
	if(entry.short.startsWith(term)){
		return 820 - Math.min(60,entry.short.length - term.length);
	}
	if(entry.lower.startsWith(term)){
		return 760 - Math.min(60,entry.lower.length - term.length);
	}
	const word = entry.words.findIndex((value) => value.startsWith(term));
	if(word !== -1){
		return 640 - word * 12;
	}
	if(term.length > 1 && term.length < 5 && (entry.initials === term || entry.full === term)){
		return 600;
	}
	if(term.length > 1 && term.length < 4 && (entry.initials.startsWith(term) || entry.full.startsWith(term))){
		return 560 - Math.min(40,entry.initials.length - term.length);
	}
	const at = entry.lower.indexOf(term);
	if(at !== -1){
		return 540 - Math.min(40,at);
	}
	if(term.length > 1 && (entry.initials.startsWith(term) || entry.full.startsWith(term))){
		return 500 - Math.min(40,entry.initials.length - term.length);
	}
	if(term.length > 2 && entry.initials.includes(term)){
		return 430;
	}
	const marker = identifier(term);
	if(marker !== null && entry.ids.some((id) => id === marker.hex)){
		return 990;
	}
	if(marker !== null && marker.exact !== true && entry.ids.some((id) => id.startsWith(marker.hex) || id.replace(/^0+/,'') === marker.hex)){
		return 700;
	}
	if(marker !== null && marker.strict){
		return 0;
	}
	if(entry.params.includes(' ' + term + ' ')){
		return 300;
	}
	if(entry.typeLower === term){
		return 290;
	}
	if(term.length > 2 && entry.params.includes(' ' + term)){
		return 250;
	}
	if(term.length > 2 && entry.typeLower.includes(term)){
		return 230;
	}
	if(term.length > 1 && entry.textLower.includes(' ' + term)){
		return 200;
	}
	if(term.length > 2 && entry.textLower.includes(term)){
		return 160;
	}
	if(term.length > 3){
		const limit = term.length > 7 ? 2 : 1;
		let best = distance(term,entry.short.slice(0,term.length + limit),limit);
		for(const value of entry.words){
			if(best <= 1){
				break;
			}
			best = Math.min(best,distance(term,value,limit));
		}
		if(best > limit){
			for(let start = 1;start < entry.words.length && best > limit;start++){
				best = Math.min(best,distance(term,entry.words.slice(start).join('').slice(0,term.length + limit),limit));
			}
		}
		if(best <= limit){
			return 130 - best * 20;
		}
	}
	if(term.length > 2){
		const density = sequence(term,entry.lower);
		if(density > .34){
			return Math.round(40 + density * 60);
		}
	}
	return 0;
}

function find(index,input,options){
	const request = parse(input);
	const kind = options && options.kind !== undefined && options.kind !== null ? options.kind : request.kind;
	const bonus = [6,2,4,8,0];
	const results = [];
	if(request.terms.length === 0){
		return { terms: [],results,counts: [0,0,0,0,0],total: 0,kind };
	}
	const counts = [0,0,0,0,0];
	const joined = request.terms.length > 1 ? request.terms.join('') : null;
	for(const entry of index){
		let score = 0;
		let matched = true;
		for(const term of request.terms){
			const value = rate(entry,term);
			if(value === 0){
				matched = false;
				break;
			}
			score += value;
		}
		if(matched === false){
			continue;
		}
		counts[entry.kind]++;
		if(kind === null || kind === entry.kind){
			const phrase = joined === null ? 0 : (entry.short.startsWith(joined) ? 140 : (entry.lower.split('.').join('').includes(joined) ? 90 : 0));
			results.push({ entry,score: score / request.terms.length + phrase + bonus[entry.kind] - entry.lower.length * .4 });
		}
	}
	results.sort((first,second) => second.score - first.score || (first.entry.lower < second.entry.lower ? -1 : 1));
	return { terms: request.terms,results,counts,total: counts.reduce((sum,count) => sum + count,0),kind };
}

function mark(name,terms){
	const lower = name.toLowerCase();
	const ranges = [];
	for(const term of terms){
		const at = lower.indexOf(term);
		if(at !== -1){
			ranges.push([at,at + term.length]);
		}
	}
	ranges.sort((first,second) => first[0] - second[0]);
	const dot = name.lastIndexOf('.');
	let html = '';
	let cursor = 0;
	const plain = (from,to) => {
		if(from >= to){
			return '';
		}
		if(dot !== -1 && from <= dot){
			const edge = Math.min(to,dot + 1);
			return '<span class="h-space">' + escape(name.slice(from,edge)) + '</span>' + escape(name.slice(edge,to));
		}
		return escape(name.slice(from,to));
	};
	for(const [start,end] of ranges){
		if(start < cursor){
			continue;
		}
		html += plain(cursor,start) + '<mark>' + escape(name.slice(start,end)) + '</mark>';
		cursor = end;
	}
	return html + plain(cursor,name.length);
}
