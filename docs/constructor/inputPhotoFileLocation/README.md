[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPhotoFileLocation

# inputPhotoFileLocation

Use this object to download a photo with [upload.getFile](../../method/upload.getFile/README.md) method

```tl
inputPhotoFileLocation#40181ffe id:long access_hash:long file_reference:bytes thumb_size:string = InputFileLocation;
```

* ID : `#40181ffe`
* Schema : API , Layer 233
* Added : [Layer 98](../../layer/98/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPhotoFileLocation/](https://tl.liveproto.dev/constructor/inputPhotoFileLocation/)
* Telegram docs : [core.telegram.org/constructor/inputPhotoFileLocation](https://core.telegram.org/constructor/inputPhotoFileLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Photo ID, obtained from the photo object |
| `access_hash` | `long` | Required | Photo's access hash, obtained from the photo object |
| `file_reference` | `bytes` | Required | File reference |
| `thumb_size` | `string` | Required | The [PhotoSize](../../type/PhotoSize/README.md) to download: must be set to the type field of the desired [PhotoSize](../../type/PhotoSize/README.md) object of the photo |

## Type

[`InputFileLocation`](../../type/InputFileLocation/README.md)

Other constructors of this type : [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md) , [`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) , [`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md)

## Related

[`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) , [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md) , [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputRichFilePhoto`](../../constructor/inputRichFilePhoto/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md)

## Layer history

* [Layer 98](../../layer/98/README.md) : Added
