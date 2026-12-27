[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputSecureFileLocation

# inputSecureFileLocation

Location of encrypted telegram passport file

```tl
inputSecureFileLocation#cbc7ee28 id:long access_hash:long = InputFileLocation;
```

* ID : `#cbc7ee28`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputSecureFileLocation/](https://tl.liveproto.dev/constructor/inputSecureFileLocation/)
* Telegram docs : [core.telegram.org/constructor/inputSecureFileLocation](https://core.telegram.org/constructor/inputSecureFileLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | File ID, id parameter value from [secureFile](../../constructor/secureFile/README.md) |
| `access_hash` | `long` | Required | Checksum, access\_hash parameter value from [secureFile](../../constructor/secureFile/README.md) |

## Type

[`InputFileLocation`](../../type/InputFileLocation/README.md)

Other constructors of this type : [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md) , [`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) , [`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md)

## Related

[`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputSecureFile`](../../constructor/inputSecureFile/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputSecureFileUploaded`](../../constructor/inputSecureFileUploaded/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`inputWebFileLocation`](../../constructor/inputWebFileLocation/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
