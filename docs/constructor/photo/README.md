[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / photo

# photo

Photo

```tl
photo#fb197a65 flags:# has_stickers:flags.0?true id:long access_hash:long file_reference:bytes date:int sizes:Vector<PhotoSize> video_sizes:flags.1?Vector<VideoSize> dc_id:int = Photo;
```

* ID : `#fb197a65`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/photo/](https://tl.liveproto.dev/constructor/photo/)
* Telegram docs : [core.telegram.org/constructor/photo](https://core.telegram.org/constructor/photo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `has_stickers` | `true` | Flag `flags.0` | Whether the photo has mask stickers attached to it |
| `id` | `long` | Required | ID |
| `access_hash` | `long` | Required | Access hash |
| `file_reference` | `bytes` | Required | file reference |
| `date` | `int` | Required | Date of upload |
| `sizes` | `Vector<`[`PhotoSize`](../../type/PhotoSize/README.md)`>` | Required | Available sizes for download |
| `video_sizes` | `Vector<`[`VideoSize`](../../type/VideoSize/README.md)`>` | Optional `flags.1` | For animated profiles, the MPEG4 videos |
| `dc_id` | `int` | Required | DC ID to use for download |

## Type

[`Photo`](../../type/Photo/README.md)

Other constructors of this type : [`photoEmpty`](../../constructor/photoEmpty/README.md)

## Related

[`chatPhoto`](../../constructor/chatPhoto/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md) , [`photoEmpty`](../../constructor/photoEmpty/README.md) , [`photoSize`](../../constructor/photoSize/README.md) , [`chatPhotoEmpty`](../../constructor/chatPhotoEmpty/README.md) , [`inputChatPhoto`](../../constructor/inputChatPhoto/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputPhotoEmpty`](../../constructor/inputPhotoEmpty/README.md)

## Layer history

* [Layer 116](../../layer/116/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 33](../../layer/33/README.md) : Changed
* [Layer 28](../../layer/28/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
