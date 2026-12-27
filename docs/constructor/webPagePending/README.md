[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webPagePending

# webPagePending

A preview of the webpage is currently being generated

```tl
webPagePending#b0d13e47 flags:# id:long url:flags.0?string date:int = WebPage;
```

* ID : `#b0d13e47`
* Schema : API , Layer 233
* Added : [Layer 26](../../layer/26/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webPagePending/](https://tl.liveproto.dev/constructor/webPagePending/)
* Telegram docs : [core.telegram.org/constructor/webPagePending](https://core.telegram.org/constructor/webPagePending)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `long` | Required | ID of preview |
| `url` | `string` | Optional `flags.0` | URL of the webpage |
| `date` | `int` | Required | When was the processing started |

## Type

[`WebPage`](../../type/WebPage/README.md)

Other constructors of this type : [`webPageEmpty`](../../constructor/webPageEmpty/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`webPageNotModified`](../../constructor/webPageNotModified/README.md)

## Related

[`webPage`](../../constructor/webPage/README.md) , [`updateWebPage`](../../constructor/updateWebPage/README.md) , [`webPageEmpty`](../../constructor/webPageEmpty/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`updateChannelWebPage`](../../constructor/updateChannelWebPage/README.md) , [`webPageAttributeStory`](../../constructor/webPageAttributeStory/README.md) , [`webPageAttributeTheme`](../../constructor/webPageAttributeTheme/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 26](../../layer/26/README.md) : Added
