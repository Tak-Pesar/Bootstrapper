[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPhotoLegacyFileLocation

# inputPhotoLegacyFileLocation

DEPRECATED legacy photo file location

```tl
inputPhotoLegacyFileLocation#d83466f3 id:long access_hash:long file_reference:bytes volume_id:long local_id:int secret:long = InputFileLocation;
```

* ID : `#d83466f3`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPhotoLegacyFileLocation/](https://tl.liveproto.dev/constructor/inputPhotoLegacyFileLocation/)
* Telegram docs : [core.telegram.org/constructor/inputPhotoLegacyFileLocation](https://core.telegram.org/constructor/inputPhotoLegacyFileLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Photo ID |
| `access_hash` | `long` | Required | Access hash |
| `file_reference` | `bytes` | Required | File reference |
| `volume_id` | `long` | Required | Volume ID |
| `local_id` | `int` | Required | Local ID |
| `secret` | `long` | Required | Secret |

## Type

[`InputFileLocation`](../../type/InputFileLocation/README.md)

Other constructors of this type : [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) , [`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md)

## Related

[`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) , [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputRichFilePhoto`](../../constructor/inputRichFilePhoto/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
