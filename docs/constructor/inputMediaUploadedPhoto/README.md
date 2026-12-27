[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMediaUploadedPhoto

# inputMediaUploadedPhoto

Photo

```tl
inputMediaUploadedPhoto#7d8375da flags:# spoiler:flags.2?true live_photo:flags.3?true file:InputFile stickers:flags.0?Vector<InputDocument> ttl_seconds:flags.1?int video:flags.3?InputDocument = InputMedia;
```

* ID : `#7d8375da`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMediaUploadedPhoto/](https://tl.liveproto.dev/constructor/inputMediaUploadedPhoto/)
* Telegram docs : [core.telegram.org/constructor/inputMediaUploadedPhoto](https://core.telegram.org/constructor/inputMediaUploadedPhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `spoiler` | `true` | Flag `flags.2` | Whether this media should be hidden behind a spoiler warning |
| `live_photo` | `true` | Flag `flags.3` | Whether this is a live photo, i.e. a still photo paired with the short video clip captured alongside it |
| `file` | [`InputFile`](../../type/InputFile/README.md) | Required | The uploaded file |
| `stickers` | `Vector<`[`InputDocument`](../../type/InputDocument/README.md)`>` | Optional `flags.0` | Attached mask stickers |
| `ttl_seconds` | `int` | Optional `flags.1` | Time to live of self-destructing photo, can be 0 to disable self-destruction, 0x7FFFFFFF to self-destruct the photo immediately after it's played; otherwise self-destructs ttl\_seconds after it's played |
| `video` | [`InputDocument`](../../type/InputDocument/README.md) | Optional `flags.3` | The short video clip of the live photo |

## Type

[`InputMedia`](../../type/InputMedia/README.md)

Other constructors of this type : [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`inputMediaPaidMedia`](../../constructor/inputMediaPaidMedia/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`inputMediaStakeDice`](../../constructor/inputMediaStakeDice/README.md) , [`inputMediaWidget`](../../constructor/inputMediaWidget/README.md) , [`inputMediaWidgetId`](../../constructor/inputMediaWidgetId/README.md)

## Related

[`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputChatUploadedPhoto`](../../constructor/inputChatUploadedPhoto/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputStickeredMediaPhoto`](../../constructor/inputStickeredMediaPhoto/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md) , [`inputChatPhoto`](../../constructor/inputChatPhoto/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 28](../../layer/28/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
