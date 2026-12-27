(function(){
'use strict';
const site = {"locales":{"en":{"site.title":"Telegram TL schema reference","site.description":"Every raw method , constructor and type of the Telegram TL schema , searchable and cross referenced","site.slogan":"Build. Integrate. Scale.","nav.home":"Overview","nav.methods":"Methods","nav.types":"Types","nav.constructors":"Constructors","nav.layers":"Layers","nav.core":"Core types","nav.schema":"Schema files","nav.browse":"Browse","nav.spaces":"Namespaces","nav.docs":"LiveProto Docs","nav.menu":"Open navigation","nav.close":"Close","nav.main":"Main navigation","nav.sidebar":"Schema navigation","nav.language":"Change language","nav.theme":"Switch between dark and light theme","nav.github":"Bootstrapper on GitHub","nav.skip":"Skip to content","nav.breadcrumbs":"Breadcrumbs","nav.top":"Back to top","nav.members":"Show the definitions of this namespace","kind.method":"Method","kind.constructor":"Constructor","kind.type":"Type","kind.namespace":"Namespace","kind.compare":"Comparison","kind.layer":"Layer","schema.api":"API","schema.mtproto":"MTProto","schema.secret":"Secret chats","count.methods":"{n} methods","count.types":"{n} types","count.constructors":"{n} constructors","list.methods":"{n} methods that can be invoked , grouped by namespace","list.types":"{n} boxed types , grouped by namespace and family","list.constructors":"{n} constructors , grouped by namespace and the family of their type","list.filter":"Filter this page","list.empty":"Nothing on this page matches the filter","list.other":"Other","list.shown":"{n} shown","space.description":"Methods , types and constructors of the {name} namespace","doc.toc":"On this page","doc.signature":"Signature","doc.parameters":"Parameters","doc.result":"Result","doc.type":"Type","doc.errors":"Possible errors","doc.constructors":"Constructors","doc.versions":"Earlier versions","doc.usage":"Used by","doc.returned":"Returned by","doc.accepted":"Accepted by","doc.contained":"Contained in","doc.related":"Related","doc.history":"Layer history","doc.since":"Since layer {n}","doc.possible":"Constructors that can be returned","doc.siblings":"Other constructors of this type","doc.nodescription":"No description is available for this definition yet","doc.showall":"Show all {n}","doc.id":"ID","doc.name":"Name","doc.official":"Telegram docs","doc.previous":"Previous","doc.next":"Next","access.title":"Who can use the method","access.users":"Accounts only","access.bots":"Bots only","access.both":"Accounts and bots","access.business":"Business connection","access.filter.all":"All","access.filter.users":"Accounts","access.filter.bots":"Bots","param.name":"Name","param.type":"Type","param.presence":"Presence","param.description":"Description","param.required":"Required","param.optional":"Optional","param.switch":"Flag","param.flags":"Bit field","error.code":"Code","error.name":"Error","labels.copy":"Copy","labels.copied":"Copied","labels.layout":"Switch between one line and one parameter per line","home.eyebrow":"Telegram TL schema","home.title":"Every raw TL definition. One search away.","home.lead":"Methods , constructors and types of the Telegram API , MTProto and secret chats schemas , generated straight from the schema files","home.search":"Search {n} definitions","home.layer":"Layer","home.latest":"Latest layer","home.methods":"Functions you can invoke on the API","home.types":"Boxed types and the constructors behind them","home.constructors":"Every object the API sends or accepts","home.core":"Builtin types and how they are serialized","home.layers":"What changed from one layer to the next","home.schema":"Download the original .tl and JSON files","core.lead":"Builtin types of the TL language that every other definition is made of","core.types":"Builtin types","core.builtins":"Builtin declarations","core.declared":"Declarations of the schema files that describe the builtin types themselves","core.uses":"Uses","core.flags":"32 bit field , every conditional parameter names the bit that tells if it is present","core.int":"32 bit signed integer , little endian","core.long":"64 bit signed integer , little endian","core.double":"64 bit floating point number , IEEE 754","core.int128":"128 bit number , 16 raw bytes","core.int256":"256 bit number , 32 raw bytes","core.int512":"512 bit number , 64 raw bytes","core.string":"Text , prefixed with its length and padded to a multiple of 4 bytes","core.bytes":"Raw bytes , serialized exactly like string","core.true":"A value without any bytes , it only exists as a bit of a bit field","core.vector":"List of values : the vector id , the number of items as int and then the items","core.Object":"Any boxed value , its constructor id tells which one it is","files.lead":"The original schema files this website is generated from , byte for byte","files.file":"File","files.schema":"Schema","files.declarations":"Declarations","files.bytes":"Bytes","files.json":"The same definitions as JSON , in the format of the official TL schema","layers.title":"Layer changelog","layers.lead":"What was added , changed and removed in every layer of the Telegram TL schema","layers.description":"Methods , constructors and types that were added , changed and removed in layer {n}","layers.archived":"{n} archived layers","layers.none":"The layer archive has not been generated yet , the changelog appears here as soon as it exists","layers.missing":"These layers are not available from any official source :","layers.same":"No schema changes","layers.client":"The previous layer was archived from another official client , so a few of these differences belong to the client and not to the layer :","layers.json":"Layer {n} is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema","layers.since":"Compared with layer {n}","layers.added":"Added","layers.changed":"Changed","layers.removed":"Removed","layers.date":"Date","layers.source":"Source","layers.files":"Files","compare.title":"Compare layers","compare.lead":"Pick any two layers and see every method , constructor and type that was added , changed or removed between them","compare.from":"From","compare.to":"To","compare.go":"Compare","compare.other":"Compare with another layer","compare.loading":"Loading the layers ...","compare.failed":"The layers could not be loaded , check your connection and try again","compare.pick":"Pick two different layers","compare.same":"These two layers have the same schema","compare.script":"The comparison needs JavaScript","missing.title":"This is not the page you are looking for","missing.text":"The definition may have been removed in a newer layer , or the address is misspelled","missing.suggest":"Did you mean","missing.home":"Back to overview","footer.made":"Made by","search.placeholder":"Search the schema...","search.label":"Search the schema","search.all":"All","search.results":"{n} results","search.recent":"Recently opened","search.suggestions":"Try one of these","search.empty":"No results for","search.hint":"Try a method name , a constructor id like #fef48f62 or a word of the description","search.loading":"Loading the search index...","search.failed":"The search index could not be loaded","search.navigate":"to navigate","search.open":"to open","search.complete":"to complete","search.dismiss":"to close","search.clear":"Clear","search.more":"Show all {n}","search.layer":"Layer {n}","search.changes":"{n} changes"},"fa":{"site.title":"مرجع اسکیمای TL تلگرام","site.description":"همه متود ها , سازنده ها و نوع های خام اسکیمای TL تلگرام , با جستجو و ارجاع متقابل","site.slogan":"بساز. متصل کن. گسترش بده.","nav.home":"نگاه کلی","nav.methods":"متود ها","nav.types":"نوع ها","nav.constructors":"سازنده ها","nav.layers":"لایه ها","nav.core":"نوع های پایه","nav.schema":"فایل های اسکیما","nav.browse":"مرور","nav.spaces":"فضاهای نام","nav.docs":"مستندات لایو پروتو","nav.menu":"باز کردن فهرست","nav.close":"بستن","nav.main":"فهرست اصلی","nav.sidebar":"فهرست اسکیما","nav.language":"تغییر زبان","nav.theme":"جابجایی بین پوسته تیره و روشن","nav.github":"بوت استرپر در گیت هاب","nav.skip":"رفتن به محتوا","nav.breadcrumbs":"مسیر صفحه","nav.top":"بازگشت به بالا","nav.members":"نمایش تعریف های این فضای نام","kind.method":"متود","kind.constructor":"سازنده","kind.type":"نوع","kind.namespace":"فضای نام","kind.compare":"مقایسه","kind.layer":"لایه","schema.api":"API","schema.mtproto":"MTProto","schema.secret":"گفتگوی محرمانه","count.methods":"{n} متود","count.types":"{n} نوع","count.constructors":"{n} سازنده","list.methods":"{n} متود قابل فراخوانی , دسته بندی شده بر اساس فضای نام","list.types":"{n} نوع , دسته بندی شده بر اساس فضای نام و خانواده","list.constructors":"{n} سازنده , دسته بندی شده بر اساس فضای نام و خانواده نوع آن ها","list.filter":"فیلتر کردن این صفحه","list.empty":"هیچ موردی در این صفحه با فیلتر جور نیست","list.other":"سایر","list.shown":"{n} مورد","space.description":"متود ها , نوع ها و سازنده های فضای نام {name}","doc.toc":"در این صفحه","doc.signature":"امضا","doc.parameters":"پارامتر ها","doc.result":"خروجی","doc.type":"نوع","doc.errors":"خطاهای احتمالی","doc.constructors":"سازنده ها","doc.versions":"نسخه های قبلی","doc.usage":"موارد استفاده","doc.returned":"خروجی این متود ها","doc.accepted":"ورودی این متود ها","doc.contained":"به کار رفته در","doc.related":"مرتبط","doc.history":"تاریخچه لایه ها","doc.since":"از لایه {n}","doc.possible":"سازنده هایی که ممکن است برگردانده شوند","doc.siblings":"سازنده های دیگر این نوع","doc.nodescription":"هنوز توضیحی برای این تعریف در دسترس نیست","doc.showall":"نمایش هر {n} مورد","doc.id":"شناسه","doc.name":"نام","doc.official":"مستندات تلگرام","doc.previous":"قبلی","doc.next":"بعدی","access.title":"چه کسی می تواند از متود استفاده کند","access.users":"فقط حساب های کاربری","access.bots":"فقط ربات ها","access.both":"حساب های کاربری و ربات ها","access.business":"اتصال بیزینس","access.filter.all":"همه","access.filter.users":"حساب ها","access.filter.bots":"ربات ها","param.name":"نام","param.type":"نوع","param.presence":"وضعیت","param.description":"توضیح","param.required":"الزامی","param.optional":"اختیاری","param.switch":"پرچم","param.flags":"میدان بیتی","error.code":"کد","error.name":"خطا","labels.copy":"کپی","labels.copied":"کپی شد","labels.layout":"جابجایی بین نمایش تک خطی و هر پارامتر در یک خط","home.eyebrow":"اسکیمای TL تلگرام","home.title":"همه تعریف های خام TL. با یک جستجو.","home.lead":"متود ها , سازنده ها و نوع های اسکیمای API تلگرام , MTProto و گفتگوی محرمانه , که مستقیم از فایل های اسکیما ساخته می شوند","home.search":"جستجو در {n} تعریف","home.layer":"لایه","home.latest":"آخرین لایه","home.methods":"تابع هایی که می توانید روی API فراخوانی کنید","home.types":"نوع ها و سازنده های پشت آن ها","home.constructors":"هر شیئی که API می فرستد یا می پذیرد","home.core":"نوع های درونی و شیوه سریالایز شدن آن ها","home.layers":"هر لایه نسبت به لایه قبل چه تغییری کرده است","home.schema":"دریافت فایل های اصلی tl. و JSON","core.lead":"نوع های درونی زبان TL که همه تعریف های دیگر از آن ها ساخته می شوند","core.types":"نوع های درونی","core.builtins":"تعریف های درونی","core.declared":"تعریف هایی از فایل های اسکیما که خود نوع های درونی را توصیف می کنند","core.uses":"دفعات استفاده","core.flags":"میدان ۳۲ بیتی , هر پارامتر شرطی نام بیتی را می آورد که وجود آن را مشخص می کند","core.int":"عدد صحیح علامت دار ۳۲ بیتی , little endian","core.long":"عدد صحیح علامت دار ۶۴ بیتی , little endian","core.double":"عدد اعشاری ۶۴ بیتی , IEEE 754","core.int128":"عدد ۱۲۸ بیتی , ۱۶ بایت خام","core.int256":"عدد ۲۵۶ بیتی , ۳۲ بایت خام","core.int512":"عدد ۵۱۲ بیتی , ۶۴ بایت خام","core.string":"متن , همراه با طول آن در ابتدا و پر شده تا مضربی از ۴ بایت","core.bytes":"بایت های خام , درست مانند string سریالایز می شود","core.true":"مقداری بدون هیچ بایت , فقط به شکل یک بیت در میدان بیتی وجود دارد","core.vector":"فهرستی از مقدارها : شناسه vector , تعداد اعضا به شکل int و سپس خود اعضا","core.Object":"هر مقدار دارای شناسه , شناسه سازنده مشخص می کند کدام است","files.lead":"فایل های اصلی اسکیما که این وب سایت از روی آن ها ساخته می شود , بایت به بایت","files.file":"فایل","files.schema":"اسکیما","files.declarations":"تعریف ها","files.bytes":"بایت","files.json":"همین تعریف ها به شکل JSON , در قالب اسکیمای رسمی TL","layers.title":"تغییرات لایه ها","layers.lead":"آنچه در هر لایه از اسکیمای TL تلگرام اضافه شده , تغییر کرده و حذف شده است","layers.description":"متود ها , سازنده ها و نوع هایی که در لایه {n} اضافه شده , تغییر کرده و حذف شده اند","layers.archived":"{n} لایه بایگانی شده","layers.none":"بایگانی لایه ها هنوز ساخته نشده است , به محض ساخته شدن تغییرات در اینجا نمایش داده می شود","layers.missing":"این لایه ها در هیچ منبع رسمی در دسترس نیستند :","layers.same":"بدون تغییر در اسکیما","layers.client":"لایه قبلی از یک کلاینت رسمی دیگر بایگانی شده است , پس بخشی از این تفاوت ها به کلاینت مربوط است و نه به لایه :","layers.json":"لایه {n} فقط به شکل اسکیمای JSON که تلگرام اندروید منتشر می کند آرشیو شده است , پس هر دو لایه در همان اسکیمای JSON مقایسه شده اند","layers.since":"در مقایسه با لایه {n}","layers.added":"اضافه شده","layers.changed":"تغییر کرده","layers.removed":"حذف شده","layers.date":"تاریخ","layers.source":"منبع","layers.files":"فایل ها","compare.title":"مقایسه لایه ها","compare.lead":"دو لایه دلخواه را انتخاب کنید و هر متود , سازنده و نوعی که بین آن ها اضافه شده , تغییر کرده یا حذف شده را ببینید","compare.from":"از","compare.to":"تا","compare.go":"مقایسه","compare.other":"مقایسه با یک لایه دیگر","compare.loading":"در حال بارگذاری لایه ها ...","compare.failed":"لایه ها بارگذاری نشدند , اتصال خود را بررسی کنید و دوباره تلاش کنید","compare.pick":"دو لایه متفاوت انتخاب کنید","compare.same":"اسکیمای این دو لایه یکسان است","compare.script":"مقایسه به جاوااسکریپت نیاز دارد","missing.title":"این صفحه ای نیست که دنبالش هستید","missing.text":"شاید این تعریف در لایه ای جدیدتر حذف شده باشد , یا نشانی اشتباه نوشته شده باشد","missing.suggest":"شاید منظورتان این بود","missing.home":"بازگشت به نگاه کلی","footer.made":"ساخته شده توسط","search.placeholder":"جستجو در اسکیما ...","search.label":"جستجو در اسکیما","search.all":"همه","search.results":"{n} نتیجه","search.recent":"به تازگی باز شده","search.suggestions":"یکی از این ها را امتحان کنید","search.empty":"نتیجه ای پیدا نشد برای","search.hint":"نام یک متود , شناسه یک سازنده مانند fef48f62# یا واژه ای از توضیح را امتحان کنید","search.loading":"در حال بارگذاری فهرست جستجو ...","search.failed":"فهرست جستجو بارگذاری نشد","search.navigate":"جابجایی","search.open":"باز کردن","search.complete":"کامل کردن","search.dismiss":"بستن","search.clear":"پاک کردن","search.more":"نمایش هر {n} مورد","search.layer":"لایه {n}","search.changes":"{n} تغییر"}},"languages":{"en":{"label":"EN","name":"English","direction":"ltr"},"fa":{"label":"FA","name":"فارسی","direction":"rtl"}},"kinds":["method","constructor","type","namespace","layer"],"starters":[[0,"messages.sendMedia"],[0,"messages.sendMessage"],[0,"messages.forwardMessages"],[2,"InputPeer"],[2,"InputUser"],[2,"InputChannel"]],"tail":"<footer class=\"site-footer\">\n<div class=\"footer-inner\">\n<div class=\"footer-bar\">\n<a class=\"footer-repo\" href=\"https://github.com/TakNone/Bootstrapper\" target=\"_blank\" rel=\"noopener\" dir=\"ltr\"><svg class=\"icon icon-brand-github\" aria-hidden=\"true\"><use href=\"/assets/icons.svg#brand-github\"/></svg><span>TakNone/Bootstrapper</span></a>\n<p class=\"footer-slogan\"><span data-t=\"site.slogan\">Build. Integrate. Scale.</span></p>\n<p class=\"footer-made\"><svg class=\"icon icon-heart\" aria-hidden=\"true\"><use href=\"/assets/icons.svg#heart\"/></svg><span><span data-t=\"footer.made\">Made by</span> <a href=\"https://TakNone.t.me\" target=\"_blank\" rel=\"noopener\" dir=\"ltr\">TakNone</a></span></p>\n</div>\n</div>\n</footer><button class=\"to-top\" type=\"button\" data-top aria-label=\"Back to top\" data-t-label=\"nav.top\" hidden><svg class=\"icon icon-arrow-up\" aria-hidden=\"true\"><use href=\"/assets/icons.svg#arrow-up\"/></svg></button>"};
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
})();
