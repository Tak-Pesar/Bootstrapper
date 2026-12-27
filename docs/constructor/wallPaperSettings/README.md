[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / wallPaperSettings

# wallPaperSettings

Wallpaper rendering information

```tl
wallPaperSettings#372efcd0 flags:# blur:flags.1?true motion:flags.2?true background_color:flags.0?int second_background_color:flags.4?int third_background_color:flags.5?int fourth_background_color:flags.6?int intensity:flags.3?int rotation:flags.4?int emoticon:flags.7?string = WallPaperSettings;
```

* ID : `#372efcd0`
* Schema : API , Layer 233
* Added : [Layer 95](../../layer/95/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/wallPaperSettings/](https://tl.liveproto.dev/constructor/wallPaperSettings/)
* Telegram docs : [core.telegram.org/constructor/wallPaperSettings](https://core.telegram.org/constructor/wallPaperSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `blur` | `true` | Flag `flags.1` | For image wallpapers : if set, the JPEG must be downscaled to fit in 450x450 square and then box-blurred with radius 12 |
| `motion` | `true` | Flag `flags.2` | If set, the background needs to be slightly moved when the device is rotated |
| `background_color` | `int` | Optional `flags.0` | Used for solid , gradient and freeform gradient fills |
| `second_background_color` | `int` | Optional `flags.4` | Used for gradient and freeform gradient fills |
| `third_background_color` | `int` | Optional `flags.5` | Used for freeform gradient fills |
| `fourth_background_color` | `int` | Optional `flags.6` | Used for freeform gradient fills |
| `intensity` | `int` | Optional `flags.3` | Used for pattern wallpapers |
| `rotation` | `int` | Optional `flags.4` | Clockwise rotation angle of the gradient, in degrees; 0-359. Should be always divisible by 45 |
| `emoticon` | `string` | Optional `flags.7` | If set, this wallpaper can be used as a channel wallpaper and is represented by the specified UTF-8 emoji |

## Type

[`WallPaperSettings`](../../type/WallPaperSettings/README.md)

## Related

[`wallPaper`](../../constructor/wallPaper/README.md) , [`inputWallPaper`](../../constructor/inputWallPaper/README.md) , [`inputWallPaperSlug`](../../constructor/inputWallPaperSlug/README.md) , [`wallPaperNoFile`](../../constructor/wallPaperNoFile/README.md) , [`inputWallPaperNoFile`](../../constructor/inputWallPaperNoFile/README.md) , [`messageActionSetChatWallPaper`](../../constructor/messageActionSetChatWallPaper/README.md) , [`codeSettings`](../../constructor/codeSettings/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Changed
* [Layer 129](../../layer/129/README.md) : Changed
* [Layer 107](../../layer/107/README.md) : Changed
* [Layer 95](../../layer/95/README.md) : Added
