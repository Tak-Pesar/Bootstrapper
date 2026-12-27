[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / document

# document

Document

```tl
document#8fd4c4d8 flags:# id:long access_hash:long file_reference:bytes date:int mime_type:string size:long thumbs:flags.0?Vector<PhotoSize> video_thumbs:flags.1?Vector<VideoSize> dc_id:int attributes:Vector<DocumentAttribute> = Document;
```

* ID : `#8fd4c4d8`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/document/](https://tl.liveproto.dev/constructor/document/)
* Telegram docs : [core.telegram.org/constructor/document](https://core.telegram.org/constructor/document)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `long` | Required | Document ID |
| `access_hash` | `long` | Required | Check sum, dependent on document ID |
| `file_reference` | `bytes` | Required | File reference |
| `date` | `int` | Required | Creation date |
| `mime_type` | `string` | Required | MIME type |
| `size` | `long` | Required | Size |
| `thumbs` | `Vector<`[`PhotoSize`](../../type/PhotoSize/README.md)`>` | Optional `flags.0` | Thumbnails |
| `video_thumbs` | `Vector<`[`VideoSize`](../../type/VideoSize/README.md)`>` | Optional `flags.1` | Video thumbnails |
| `dc_id` | `int` | Required | DC ID |
| `attributes` | `Vector<`[`DocumentAttribute`](../../type/DocumentAttribute/README.md)`>` | Required | Attributes |

## Type

[`Document`](../../type/Document/README.md)

Other constructors of this type : [`documentEmpty`](../../constructor/documentEmpty/README.md)

## Related

[`documentEmpty`](../../constructor/documentEmpty/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`webDocument`](../../constructor/webDocument/README.md) , [`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) , [`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md) , [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 114](../../layer/114/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Changed
* [Layer 86](../../layer/86/README.md) : Changed
* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Changed
* [Layer 22](../../layer/22/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
