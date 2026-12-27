[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webPageNotModified

# webPageNotModified

The preview of the webpage hasn't changed

```tl
webPageNotModified#7311ca11 flags:# cached_page_views:flags.0?int = WebPage;
```

* ID : `#7311ca11`
* Schema : API , Layer 233
* Added : [Layer 59](../../layer/59/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webPageNotModified/](https://tl.liveproto.dev/constructor/webPageNotModified/)
* Telegram docs : [core.telegram.org/constructor/webPageNotModified](https://core.telegram.org/constructor/webPageNotModified)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `cached_page_views` | `int` | Optional `flags.0` | Page view count |

## Type

[`WebPage`](../../type/WebPage/README.md)

Other constructors of this type : [`webPageEmpty`](../../constructor/webPageEmpty/README.md) , [`webPagePending`](../../constructor/webPagePending/README.md) , [`webPage`](../../constructor/webPage/README.md)

## Related

[`webPage`](../../constructor/webPage/README.md) , [`updateWebPage`](../../constructor/updateWebPage/README.md) , [`webPageEmpty`](../../constructor/webPageEmpty/README.md) , [`webPagePending`](../../constructor/webPagePending/README.md) , [`botAppNotModified`](../../constructor/botAppNotModified/README.md) , [`emojiListNotModified`](../../constructor/emojiListNotModified/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md)

## Layer history

* [Layer 111](../../layer/111/README.md) : Changed
* [Layer 59](../../layer/59/README.md) : Added
