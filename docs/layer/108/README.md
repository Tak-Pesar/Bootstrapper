[Overview](../../README.md) / [Layers](../../layers.md) / Layer 108

# Layer 108

Compared with layer 107

* Date : 2019-12-29
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/49129c1529a2c649c31043fa7d5dde9b5c49149e/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 107](../../layer/107/README.md)
* Next : [Layer 109](../../layer/109/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/108/](https://tl.liveproto.dev/layer/108/)

## Constructors `+1 ~1`

### Added 1

```diff
+ webPageAttributeTheme#54b56617 flags:# documents:flags.0?Vector<Document> settings:flags.1?ThemeSettings = WebPageAttribute;
```

[`webPageAttributeTheme`](../../constructor/webPageAttributeTheme/README.md)

### Changed 1

```diff
- webPage#fa64e172 flags:# id:long url:string display_url:string hash:int type:flags.0?string site_name:flags.1?string title:flags.2?string description:flags.3?string photo:flags.4?Photo embed_url:flags.5?string embed_type:flags.5?string embed_width:flags.6?int embed_height:flags.6?int duration:flags.7?int author:flags.8?string document:flags.9?Document documents:flags.11?Vector<Document> cached_page:flags.10?Page = WebPage;
+ webPage#e89c45b2 flags:# id:long url:string display_url:string hash:int type:flags.0?string site_name:flags.1?string title:flags.2?string description:flags.3?string photo:flags.4?Photo embed_url:flags.5?string embed_type:flags.5?string embed_width:flags.6?int embed_height:flags.6?int duration:flags.7?int author:flags.8?string document:flags.9?Document cached_page:flags.10?Page attributes:flags.12?Vector<WebPageAttribute> = WebPage;
```

[`webPage`](../../constructor/webPage/README.md)

## Types `+1`

### Added 1

[`WebPageAttribute`](../../type/WebPageAttribute/README.md)
