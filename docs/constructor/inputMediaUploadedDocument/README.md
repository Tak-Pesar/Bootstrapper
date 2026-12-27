[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMediaUploadedDocument

# inputMediaUploadedDocument

New document

```tl
inputMediaUploadedDocument#37c9330 flags:# nosound_video:flags.3?true force_file:flags.4?true spoiler:flags.5?true file:InputFile thumb:flags.2?InputFile mime_type:string attributes:Vector<DocumentAttribute> stickers:flags.0?Vector<InputDocument> video_cover:flags.6?InputPhoto video_timestamp:flags.7?int ttl_seconds:flags.1?int = InputMedia;
```

* ID : `#037c9330`
* Schema : API , Layer 233
* Added : [Layer 10](../../layer/10/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMediaUploadedDocument/](https://tl.liveproto.dev/constructor/inputMediaUploadedDocument/)
* Telegram docs : [core.telegram.org/constructor/inputMediaUploadedDocument](https://core.telegram.org/constructor/inputMediaUploadedDocument)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `nosound_video` | `true` | Flag `flags.3` | Whether to send the file as a video even if it doesn't have an audio track (i.e. if set, the [documentAttributeAnimated](../../constructor/documentAttributeAnimated/README.md) attribute will not be set even for videos without audio) |
| `force_file` | `true` | Flag `flags.4` | Force the media file to be uploaded as document |
| `spoiler` | `true` | Flag `flags.5` | Whether this media should be hidden behind a spoiler warning |
| `file` | [`InputFile`](../../type/InputFile/README.md) | Required | The uploaded file |
| `thumb` | [`InputFile`](../../type/InputFile/README.md) | Optional `flags.2` | Thumbnail of the document, uploaded as for the file |
| `mime_type` | `string` | Required | MIME type of document |
| `attributes` | `Vector<`[`DocumentAttribute`](../../type/DocumentAttribute/README.md)`>` | Required | Attributes that specify the type of the document (video, audio, voice, sticker, etc.) |
| `stickers` | `Vector<`[`InputDocument`](../../type/InputDocument/README.md)`>` | Optional `flags.0` | Attached stickers |
| `video_cover` | [`InputPhoto`](../../type/InputPhoto/README.md) | Optional `flags.6` | Start playing the video at the specified timestamp (seconds) |
| `video_timestamp` | `int` | Optional `flags.7` | Start playing the video at the specified timestamp (seconds) |
| `ttl_seconds` | `int` | Optional `flags.1` | Time to live of self-destructing document, can be 0 to disable self-destruction, 0x7FFFFFFF to self-destruct the document immediately after it's played; otherwise self-destructs ttl\_seconds after it's played |

## Type

[`InputMedia`](../../type/InputMedia/README.md)

Other constructors of this type : [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`inputMediaPaidMedia`](../../constructor/inputMediaPaidMedia/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`inputMediaStakeDice`](../../constructor/inputMediaStakeDice/README.md) , [`inputMediaWidget`](../../constructor/inputMediaWidget/README.md) , [`inputMediaWidgetId`](../../constructor/inputMediaWidgetId/README.md)

## Related

[`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputStickeredMediaDocument`](../../constructor/inputStickeredMediaDocument/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`inputDocumentEmpty`](../../constructor/inputDocumentEmpty/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 115](../../layer/115/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 44](../../layer/44/README.md) : Changed
* [Layer 22](../../layer/22/README.md) : Changed
* [Layer 10](../../layer/10/README.md) : Added
