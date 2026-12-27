[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / page

# page

Instant view page

```tl
page#98657f0d flags:# part:flags.0?true rtl:flags.1?true v2:flags.2?true url:string blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> views:flags.3?int = Page;
```

* ID : `#98657f0d`
* Schema : API , Layer 233
* Added : [Layer 88](../../layer/88/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/page/](https://tl.liveproto.dev/constructor/page/)
* Telegram docs : [core.telegram.org/constructor/page](https://core.telegram.org/constructor/page)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `part` | `true` | Flag `flags.0` | Indicates that not full page preview is available to the client and it will need to fetch full Instant View from the server using [messages.getWebPagePreview](../../method/messages.getWebPagePreview/README.md) |
| `rtl` | `true` | Flag `flags.1` | Whether the page contains RTL text |
| `v2` | `true` | Flag `flags.2` | Whether this is an IV v2 page |
| `url` | `string` | Required | Original page HTTP URL |
| `blocks` | `Vector<`[`PageBlock`](../../type/PageBlock/README.md)`>` | Required | Page elements (like with HTML elements, only as TL constructors) |
| `photos` | `Vector<`[`Photo`](../../type/Photo/README.md)`>` | Required | Photos in page |
| `documents` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | Media in page |
| `views` | `int` | Optional `flags.3` | View count |

## Type

[`Page`](../../type/Page/README.md)

## Related

[`pageButton`](../../constructor/pageButton/README.md) , [`pageCaption`](../../constructor/pageCaption/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) , [`pageBlockChannel`](../../constructor/pageBlockChannel/README.md) , [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md)

## Layer history

* [Layer 111](../../layer/111/README.md) : Changed
* [Layer 90](../../layer/90/README.md) : Changed
* [Layer 89](../../layer/89/README.md) : Changed
* [Layer 88](../../layer/88/README.md) : Added
