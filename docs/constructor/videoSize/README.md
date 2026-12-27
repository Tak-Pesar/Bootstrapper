[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / videoSize

# videoSize

An animated profile picture in MPEG4 format

```tl
videoSize#de33b094 flags:# type:string w:int h:int size:int video_start_ts:flags.0?double = VideoSize;
```

* ID : `#de33b094`
* Schema : API , Layer 233
* Added : [Layer 114](../../layer/114/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/videoSize/](https://tl.liveproto.dev/constructor/videoSize/)
* Telegram docs : [core.telegram.org/constructor/videoSize](https://core.telegram.org/constructor/videoSize)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `type` | `string` | Required | videoSize.type value |
| `w` | `int` | Required | Video width |
| `h` | `int` | Required | Video height |
| `size` | `int` | Required | File size |
| `video_start_ts` | `double` | Optional `flags.0` | Timestamp that should be shown as static preview to the user (seconds) |

## Type

[`VideoSize`](../../type/VideoSize/README.md)

Other constructors of this type : [`videoSizeEmojiMarkup`](../../constructor/videoSizeEmojiMarkup/README.md) , [`videoSizeStickerMarkup`](../../constructor/videoSizeStickerMarkup/README.md)

## Related

[`videoSizeEmojiMarkup`](../../constructor/videoSizeEmojiMarkup/README.md) , [`videoSizeStickerMarkup`](../../constructor/videoSizeStickerMarkup/README.md) , [`photoSize`](../../constructor/photoSize/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`pageBlockVideo`](../../constructor/pageBlockVideo/README.md) , [`photoCachedSize`](../../constructor/photoCachedSize/README.md) , [`photoPathSize`](../../constructor/photoPathSize/README.md) , [`photoSizeEmpty`](../../constructor/photoSizeEmpty/README.md)

## Layer history

* [Layer 128](../../layer/128/README.md) : Changed
* [Layer 116](../../layer/116/README.md) : Changed
* [Layer 114](../../layer/114/README.md) : Added
