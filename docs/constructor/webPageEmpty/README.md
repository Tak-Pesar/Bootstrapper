[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webPageEmpty

# webPageEmpty

No preview is available for the webpage

```tl
webPageEmpty#211a1788 flags:# id:long url:flags.0?string = WebPage;
```

* ID : `#211a1788`
* Schema : API , Layer 233
* Added : [Layer 26](../../layer/26/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webPageEmpty/](https://tl.liveproto.dev/constructor/webPageEmpty/)
* Telegram docs : [core.telegram.org/constructor/webPageEmpty](https://core.telegram.org/constructor/webPageEmpty)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `long` | Required | Preview ID |
| `url` | `string` | Optional `flags.0` | URL of the webpage |

## Type

[`WebPage`](../../type/WebPage/README.md)

Other constructors of this type : [`webPagePending`](../../constructor/webPagePending/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`webPageNotModified`](../../constructor/webPageNotModified/README.md)

## Related

[`webPage`](../../constructor/webPage/README.md) , [`updateWebPage`](../../constructor/updateWebPage/README.md) , [`webPagePending`](../../constructor/webPagePending/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`updateChannelWebPage`](../../constructor/updateChannelWebPage/README.md) , [`webPageAttributeStory`](../../constructor/webPageAttributeStory/README.md) , [`webPageAttributeTheme`](../../constructor/webPageAttributeTheme/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 26](../../layer/26/README.md) : Added
