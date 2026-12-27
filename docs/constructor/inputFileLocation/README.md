[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputFileLocation

# inputFileLocation

DEPRECATED location of a photo

```tl
inputFileLocation#dfdaabe1 volume_id:long local_id:int secret:long file_reference:bytes = InputFileLocation;
```

* ID : `#dfdaabe1`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputFileLocation/](https://tl.liveproto.dev/constructor/inputFileLocation/)
* Telegram docs : [core.telegram.org/constructor/inputFileLocation](https://core.telegram.org/constructor/inputFileLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `volume_id` | `long` | Required | Server volume |
| `local_id` | `int` | Required | File identifier |
| `secret` | `long` | Required | Check sum to access the file |
| `file_reference` | `bytes` | Required | File reference |

## Type

[`InputFileLocation`](../../type/InputFileLocation/README.md)

Other constructors of this type : [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md) , [`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) , [`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md)

## Related

[`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`inputWebFileLocation`](../../constructor/inputWebFileLocation/README.md) , [`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) , [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
