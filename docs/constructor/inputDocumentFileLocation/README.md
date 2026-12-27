[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputDocumentFileLocation

# inputDocumentFileLocation

Document location (video, voice, audio, basically every type except photo)

```tl
inputDocumentFileLocation#bad07584 id:long access_hash:long file_reference:bytes thumb_size:string = InputFileLocation;
```

* ID : `#bad07584`
* Schema : API , Layer 233
* Added : [Layer 10](../../layer/10/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputDocumentFileLocation/](https://tl.liveproto.dev/constructor/inputDocumentFileLocation/)
* Telegram docs : [core.telegram.org/constructor/inputDocumentFileLocation](https://core.telegram.org/constructor/inputDocumentFileLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Document ID |
| `access_hash` | `long` | Required | access\_hash parameter from the document constructor |
| `file_reference` | `bytes` | Required | File reference |
| `thumb_size` | `string` | Required | Thumbnail size to download the thumbnail |

## Type

[`InputFileLocation`](../../type/InputFileLocation/README.md)

Other constructors of this type : [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md) , [`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) , [`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md)

## Related

[`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputFileStoryDocument`](../../constructor/inputFileStoryDocument/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputRichFileDocument`](../../constructor/inputRichFileDocument/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`inputWebFileLocation`](../../constructor/inputWebFileLocation/README.md)

## Layer history

* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 86](../../layer/86/README.md) : Changed
* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Changed
* [Layer 10](../../layer/10/README.md) : Added
