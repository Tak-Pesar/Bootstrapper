[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WallPaperSettings

# WallPaperSettings

Wallpaper rendering information

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WallPaperSettings/](https://tl.liveproto.dev/type/WallPaperSettings/)
* Telegram docs : [core.telegram.org/type/WallPaperSettings](https://core.telegram.org/type/WallPaperSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`wallPaperSettings`](../../constructor/wallPaperSettings/README.md) | `#372efcd0` | Wallpaper rendering information |

## Signature

```tl
wallPaperSettings#372efcd0 flags:# blur:flags.1?true motion:flags.2?true background_color:flags.0?int second_background_color:flags.4?int third_background_color:flags.5?int fourth_background_color:flags.6?int intensity:flags.3?int rotation:flags.4?int emoticon:flags.7?string = WallPaperSettings;
```

## Used by

### Accepted by 4

[`account.installWallPaper`](../../method/account.installWallPaper/README.md) , [`account.saveWallPaper`](../../method/account.saveWallPaper/README.md) , [`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md) , [`messages.setChatWallPaper`](../../method/messages.setChatWallPaper/README.md)

### Contained in 3

[`inputThemeSettings`](../../constructor/inputThemeSettings/README.md) , [`wallPaper`](../../constructor/wallPaper/README.md) , [`wallPaperNoFile`](../../constructor/wallPaperNoFile/README.md)

## Layer history

* [Layer 95](../../layer/95/README.md) : Added
