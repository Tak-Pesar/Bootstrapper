[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / documentAttributeVideo

# documentAttributeVideo

Defines a video

```tl
documentAttributeVideo#43c57c48 flags:# round_message:flags.0?true supports_streaming:flags.1?true nosound:flags.3?true duration:double w:int h:int preload_prefix_size:flags.2?int video_start_ts:flags.4?double video_codec:flags.5?string = DocumentAttribute;
```

* ID : `#43c57c48`
* Schema : API , Layer 233
* Added : [Layer 22](../../layer/22/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/documentAttributeVideo/](https://tl.liveproto.dev/constructor/documentAttributeVideo/)
* Telegram docs : [core.telegram.org/constructor/documentAttributeVideo](https://core.telegram.org/constructor/documentAttributeVideo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `round_message` | `true` | Flag `flags.0` | Whether this is a round video |
| `supports_streaming` | `true` | Flag `flags.1` | Whether the video supports streaming |
| `nosound` | `true` | Flag `flags.3` | Whether the specified document is a video file with no audio tracks |
| `duration` | `double` | Required | Duration in seconds |
| `w` | `int` | Required | Video width |
| `h` | `int` | Required | Video height |
| `preload_prefix_size` | `int` | Optional `flags.2` | Number of bytes to preload when preloading videos (particularly video stories) |
| `video_start_ts` | `double` | Optional `flags.4` | Floating point UNIX timestamp in seconds, indicating the frame of the video that should be used as static preview and thumbnail |
| `video_codec` | `string` | Optional `flags.5` | Codec used for the video, i.e. "h264", "h265", or "av1" |

## Type

[`DocumentAttribute`](../../type/DocumentAttribute/README.md)

Other constructors of this type : [`documentAttributeImageSize`](../../constructor/documentAttributeImageSize/README.md) , [`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md) , [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) , [`documentAttributeHasStickers`](../../constructor/documentAttributeHasStickers/README.md) , [`documentAttributeCustomEmoji`](../../constructor/documentAttributeCustomEmoji/README.md)

## Related

[`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) , [`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md) , [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`documentAttributeCustomEmoji`](../../constructor/documentAttributeCustomEmoji/README.md) , [`documentAttributeHasStickers`](../../constructor/documentAttributeHasStickers/README.md) , [`documentAttributeImageSize`](../../constructor/documentAttributeImageSize/README.md) , [`document`](../../constructor/document/README.md)

## Layer history

* [Layer 188](../../layer/188/README.md) : Changed
* [Layer 185](../../layer/185/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 66](../../layer/66/README.md) : Changed
* [Layer 22](../../layer/22/README.md) : Added
