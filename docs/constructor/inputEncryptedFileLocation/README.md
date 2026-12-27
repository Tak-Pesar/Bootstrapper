[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputEncryptedFileLocation

# inputEncryptedFileLocation

Location of encrypted secret chat file

```tl
inputEncryptedFileLocation#f5235d55 id:long access_hash:long = InputFileLocation;
```

* ID : `#f5235d55`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputEncryptedFileLocation/](https://tl.liveproto.dev/constructor/inputEncryptedFileLocation/)
* Telegram docs : [core.telegram.org/constructor/inputEncryptedFileLocation](https://core.telegram.org/constructor/inputEncryptedFileLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | File ID, id parameter value from [encryptedFile](../../constructor/encryptedFile/README.md) |
| `access_hash` | `long` | Required | Checksum, access\_hash parameter value from [encryptedFile](../../constructor/encryptedFile/README.md) |

## Type

[`InputFileLocation`](../../type/InputFileLocation/README.md)

Other constructors of this type : [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md) , [`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) , [`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md)

## Related

[`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md) , [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) , [`inputEncryptedFileUploaded`](../../constructor/inputEncryptedFileUploaded/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
