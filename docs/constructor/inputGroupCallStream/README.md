[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputGroupCallStream

# inputGroupCallStream

Identifies a media chunk of an RTMP-mode video chat, livestream or live story, see playing an RTMP livestream

```tl
inputGroupCallStream#598a92a flags:# call:InputGroupCall time_ms:long scale:int video_channel:flags.0?int video_quality:flags.0?int = InputFileLocation;
```

* ID : `#0598a92a`
* Schema : API , Layer 233
* Added : [Layer 125](../../layer/125/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputGroupCallStream/](https://tl.liveproto.dev/constructor/inputGroupCallStream/)
* Telegram docs : [core.telegram.org/constructor/inputGroupCallStream](https://core.telegram.org/constructor/inputGroupCallStream)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | RTMP-mode group call |
| `time_ms` | `long` | Required | Timestamp of the chunk to fetch, in milliseconds |
| `scale` | `int` | Required | Specifies the duration of the media segment to fetch in milliseconds, by bitshifting 1000 to the right scale times: duration\_ms := 1000 \>\> scale |
| `video_channel` | `int` | Optional `flags.0` | [groupCallStreamChannel](../../constructor/groupCallStreamChannel/README.md).channel value of the video channel to fetch; unified video uses channel 1. Omit together with video\_quality to fetch audio |
| `video_quality` | `int` | Optional `flags.0` | Selected video quality (0 = lowest, 1 = medium, 2 = best) |

## Type

[`InputFileLocation`](../../type/InputFileLocation/README.md)

Other constructors of this type : [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md) , [`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md)

## Related

[`inputGroupCall`](../../constructor/inputGroupCall/README.md) , [`groupCallStreamChannel`](../../constructor/groupCallStreamChannel/README.md) , [`inputGroupCallSlug`](../../constructor/inputGroupCallSlug/README.md) , [`inputGroupCallInviteMessage`](../../constructor/inputGroupCallInviteMessage/README.md) , [`groupCall`](../../constructor/groupCall/README.md) , [`groupCallDiscarded`](../../constructor/groupCallDiscarded/README.md) , [`groupCallDonor`](../../constructor/groupCallDonor/README.md) , [`groupCallMessage`](../../constructor/groupCallMessage/README.md)

## Layer history

* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 125](../../layer/125/README.md) : Added
