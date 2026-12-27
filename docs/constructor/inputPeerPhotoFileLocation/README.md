[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPeerPhotoFileLocation

# inputPeerPhotoFileLocation

Location of profile photo of channel/group/supergroup/user

```tl
inputPeerPhotoFileLocation#37257e99 flags:# big:flags.0?true peer:InputPeer photo_id:long = InputFileLocation;
```

* ID : `#37257e99`
* Schema : API , Layer 233
* Added : [Layer 98](../../layer/98/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPeerPhotoFileLocation/](https://tl.liveproto.dev/constructor/inputPeerPhotoFileLocation/)
* Telegram docs : [core.telegram.org/constructor/inputPeerPhotoFileLocation](https://core.telegram.org/constructor/inputPeerPhotoFileLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `big` | `true` | Flag `flags.0` | Whether to download the high-quality version of the picture |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer whose profile picture should be downloaded |
| `photo_id` | `long` | Required | Photo ID |

## Type

[`InputFileLocation`](../../type/InputFileLocation/README.md)

Other constructors of this type : [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) , [`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md)

## Related

[`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md) , [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputRichFilePhoto`](../../constructor/inputRichFilePhoto/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md)

## Layer history

* [Layer 128](../../layer/128/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Added
