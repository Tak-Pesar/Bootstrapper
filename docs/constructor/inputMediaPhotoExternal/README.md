[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMediaPhotoExternal

# inputMediaPhotoExternal

New photo that will be uploaded by the server using the specified URL

```tl
inputMediaPhotoExternal#e5bbfe1a flags:# spoiler:flags.1?true url:string ttl_seconds:flags.0?int = InputMedia;
```

* ID : `#e5bbfe1a`
* Schema : API , Layer 233
* Added : [Layer 55](../../layer/55/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMediaPhotoExternal/](https://tl.liveproto.dev/constructor/inputMediaPhotoExternal/)
* Telegram docs : [core.telegram.org/constructor/inputMediaPhotoExternal](https://core.telegram.org/constructor/inputMediaPhotoExternal)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `spoiler` | `true` | Flag `flags.1` | Whether this media should be hidden behind a spoiler warning |
| `url` | `string` | Required | URL of the photo |
| `ttl_seconds` | `int` | Optional `flags.0` | Time to live of self-destructing photo, can be 0 to disable self-destruction, 0x7FFFFFFF to self-destruct the photo immediately after it's played; otherwise self-destructs ttl\_seconds after it's played |

## Type

[`InputMedia`](../../type/InputMedia/README.md)

Other constructors of this type : [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`inputMediaPaidMedia`](../../constructor/inputMediaPaidMedia/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`inputMediaStakeDice`](../../constructor/inputMediaStakeDice/README.md) , [`inputMediaWidget`](../../constructor/inputMediaWidget/README.md) , [`inputMediaWidgetId`](../../constructor/inputMediaWidgetId/README.md)

## Related

[`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputStickeredMediaPhoto`](../../constructor/inputStickeredMediaPhoto/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md) , [`inputChatPhoto`](../../constructor/inputChatPhoto/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md)

## Layer history

* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 55](../../layer/55/README.md) : Added
