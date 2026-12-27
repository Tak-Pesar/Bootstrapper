[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WebPage

# WebPage

Instant View webpage preview

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WebPage/](https://tl.liveproto.dev/type/WebPage/)
* Telegram docs : [core.telegram.org/type/WebPage](https://core.telegram.org/type/WebPage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`webPageEmpty`](../../constructor/webPageEmpty/README.md) | `#211a1788` | No preview is available for the webpage |
| [`webPagePending`](../../constructor/webPagePending/README.md) | `#b0d13e47` | A preview of the webpage is currently being generated |
| [`webPage`](../../constructor/webPage/README.md) | `#e89c45b2` | Webpage preview |
| [`webPageNotModified`](../../constructor/webPageNotModified/README.md) | `#7311ca11` | The preview of the webpage hasn't changed |

## Signature

```tl
webPageEmpty#211a1788 flags:# id:long url:flags.0?string = WebPage;
webPagePending#b0d13e47 flags:# id:long url:flags.0?string date:int = WebPage;
webPage#e89c45b2 flags:# has_large_media:flags.13?true video_cover_photo:flags.14?true id:long url:string display_url:string hash:int type:flags.0?string site_name:flags.1?string title:flags.2?string description:flags.3?string photo:flags.4?Photo embed_url:flags.5?string embed_type:flags.5?string embed_width:flags.6?int embed_height:flags.6?int duration:flags.7?int author:flags.8?string document:flags.9?Document cached_page:flags.10?Page attributes:flags.12?Vector<WebPageAttribute> = WebPage;
webPageNotModified#7311ca11 flags:# cached_page_views:flags.0?int = WebPage;
```

## Used by

### Contained in 4

[`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messages.webPage`](../../constructor/messages.webPage/README.md) , [`updateChannelWebPage`](../../constructor/updateChannelWebPage/README.md) , [`updateWebPage`](../../constructor/updateWebPage/README.md)

## Layer history

* [Layer 27](../../layer/27/README.md) : Added
