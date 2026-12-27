[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPhoto

# inputPhoto

Defines a photo for further interaction

```tl
inputPhoto#3bb3b94a id:long access_hash:long file_reference:bytes = InputPhoto;
```

* ID : `#3bb3b94a`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPhoto/](https://tl.liveproto.dev/constructor/inputPhoto/)
* Telegram docs : [core.telegram.org/constructor/inputPhoto](https://core.telegram.org/constructor/inputPhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Photo identifier |
| `access_hash` | `long` | Required | access\_hash value from the photo constructor |
| `file_reference` | `bytes` | Required | File reference |

## Type

[`InputPhoto`](../../type/InputPhoto/README.md)

Other constructors of this type : [`inputPhotoEmpty`](../../constructor/inputPhotoEmpty/README.md)

## Related

[`inputChatPhoto`](../../constructor/inputChatPhoto/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputPhotoEmpty`](../../constructor/inputPhotoEmpty/README.md) , [`inputChatPhotoEmpty`](../../constructor/inputChatPhotoEmpty/README.md) , [`inputChatUploadedPhoto`](../../constructor/inputChatUploadedPhoto/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputMessagesFilterPhotos`](../../constructor/inputMessagesFilterPhotos/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
