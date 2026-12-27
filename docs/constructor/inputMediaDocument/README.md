[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMediaDocument

# inputMediaDocument

Forwarded document

```tl
inputMediaDocument#a8763ab5 flags:# spoiler:flags.2?true id:InputDocument video_cover:flags.3?InputPhoto video_timestamp:flags.4?int ttl_seconds:flags.0?int query:flags.1?string = InputMedia;
```

* ID : `#a8763ab5`
* Schema : API , Layer 233
* Added : [Layer 10](../../layer/10/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMediaDocument/](https://tl.liveproto.dev/constructor/inputMediaDocument/)
* Telegram docs : [core.telegram.org/constructor/inputMediaDocument](https://core.telegram.org/constructor/inputMediaDocument)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `spoiler` | `true` | Flag `flags.2` | Whether this media should be hidden behind a spoiler warning |
| `id` | [`InputDocument`](../../type/InputDocument/README.md) | Required | The document to be forwarded |
| `video_cover` | [`InputPhoto`](../../type/InputPhoto/README.md) | Optional `flags.3` | Custom video cover |
| `video_timestamp` | `int` | Optional `flags.4` | Start playing the video at the specified timestamp (seconds) |
| `ttl_seconds` | `int` | Optional `flags.0` | Time to live of self-destructing document, can be 0 to disable self-destruction, 0x7FFFFFFF to self-destruct the document immediately after it's played; otherwise self-destructs ttl\_seconds after it's played |
| `query` | `string` | Optional `flags.1` | Text query or emoji that was used by the user to find this sticker or GIF: used to improve search result relevance |

## Type

[`InputMedia`](../../type/InputMedia/README.md)

Other constructors of this type : [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`inputMediaPaidMedia`](../../constructor/inputMediaPaidMedia/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`inputMediaStakeDice`](../../constructor/inputMediaStakeDice/README.md) , [`inputMediaWidget`](../../constructor/inputMediaWidget/README.md) , [`inputMediaWidgetId`](../../constructor/inputMediaWidgetId/README.md)

## Related

[`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputStickeredMediaDocument`](../../constructor/inputStickeredMediaDocument/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`inputDocumentEmpty`](../../constructor/inputDocumentEmpty/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 44](../../layer/44/README.md) : Changed
* [Layer 10](../../layer/10/README.md) : Added
