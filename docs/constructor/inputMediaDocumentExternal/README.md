[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMediaDocumentExternal

# inputMediaDocumentExternal

Document that will be downloaded by the telegram servers

```tl
inputMediaDocumentExternal#779600f9 flags:# spoiler:flags.1?true url:string ttl_seconds:flags.0?int video_cover:flags.2?InputPhoto video_timestamp:flags.3?int = InputMedia;
```

* ID : `#779600f9`
* Schema : API , Layer 233
* Added : [Layer 55](../../layer/55/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMediaDocumentExternal/](https://tl.liveproto.dev/constructor/inputMediaDocumentExternal/)
* Telegram docs : [core.telegram.org/constructor/inputMediaDocumentExternal](https://core.telegram.org/constructor/inputMediaDocumentExternal)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `spoiler` | `true` | Flag `flags.1` | Whether this media should be hidden behind a spoiler warning |
| `url` | `string` | Required | URL of the document |
| `ttl_seconds` | `int` | Optional `flags.0` | Time to live of self-destructing document, can be 0 to disable self-destruction, 0x7FFFFFFF to self-destruct the document immediately after it's played; otherwise self-destructs ttl\_seconds after it's played |
| `video_cover` | [`InputPhoto`](../../type/InputPhoto/README.md) | Optional `flags.2` | Custom video cover |
| `video_timestamp` | `int` | Optional `flags.3` | Start playing the video at the specified timestamp (seconds) |

## Type

[`InputMedia`](../../type/InputMedia/README.md)

Other constructors of this type : [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`inputMediaPaidMedia`](../../constructor/inputMediaPaidMedia/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`inputMediaStakeDice`](../../constructor/inputMediaStakeDice/README.md) , [`inputMediaWidget`](../../constructor/inputMediaWidget/README.md) , [`inputMediaWidgetId`](../../constructor/inputMediaWidgetId/README.md)

## Related

[`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputStickeredMediaDocument`](../../constructor/inputStickeredMediaDocument/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`inputDocumentEmpty`](../../constructor/inputDocumentEmpty/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 55](../../layer/55/README.md) : Added
