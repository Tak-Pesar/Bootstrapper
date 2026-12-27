[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputFileLocation

# InputFileLocation

Defines the location of a file for download

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputFileLocation/](https://tl.liveproto.dev/type/InputFileLocation/)
* Telegram docs : [core.telegram.org/type/InputFileLocation](https://core.telegram.org/type/InputFileLocation)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputFileLocation`](../../constructor/inputFileLocation/README.md) | `#dfdaabe1` | DEPRECATED location of a photo |
| [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) | `#f5235d55` | Location of encrypted secret chat file |
| [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) | `#bad07584` | Document location (video, voice, audio, basically every type except photo) |
| [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) | `#cbc7ee28` | Location of encrypted telegram passport file |
| [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) | `#29be5899` | Used to download a JSON file that will contain all personal data related to features that do not have a specialized takeout method yet, see here for… |
| [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) | `#40181ffe` | Use this object to download a photo with upload.getFile method |
| [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md) | `#d83466f3` | DEPRECATED legacy photo file location |
| [`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) | `#37257e99` | Location of profile photo of channel/group/supergroup/user |
| [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) | `#9d84f3db` | Location of stickerset thumbnail (see files) |
| [`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md) | `#0598a92a` | Identifies a media chunk of an RTMP-mode video chat, livestream or live story, see playing an RTMP livestream |

## Signature

```tl
inputFileLocation#dfdaabe1 volume_id:long local_id:int secret:long file_reference:bytes = InputFileLocation;
inputEncryptedFileLocation#f5235d55 id:long access_hash:long = InputFileLocation;
inputDocumentFileLocation#bad07584 id:long access_hash:long file_reference:bytes thumb_size:string = InputFileLocation;
inputSecureFileLocation#cbc7ee28 id:long access_hash:long = InputFileLocation;
inputTakeoutFileLocation#29be5899 = InputFileLocation;
inputPhotoFileLocation#40181ffe id:long access_hash:long file_reference:bytes thumb_size:string = InputFileLocation;
inputPhotoLegacyFileLocation#d83466f3 id:long access_hash:long file_reference:bytes volume_id:long local_id:int secret:long = InputFileLocation;
inputPeerPhotoFileLocation#37257e99 flags:# big:flags.0?true peer:InputPeer photo_id:long = InputFileLocation;
inputStickerSetThumb#9d84f3db stickerset:InputStickerSet thumb_version:int = InputFileLocation;
inputGroupCallStream#598a92a flags:# call:InputGroupCall time_ms:long scale:int video_channel:flags.0?int video_quality:flags.0?int = InputFileLocation;
```

## Used by

### Accepted by 2

[`upload.getFile`](../../method/upload.getFile/README.md) , [`upload.getFileHashes`](../../method/upload.getFileHashes/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
