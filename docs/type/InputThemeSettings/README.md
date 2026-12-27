[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputThemeSettings

# InputThemeSettings

Theme settings

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputThemeSettings/](https://tl.liveproto.dev/type/InputThemeSettings/)
* Telegram docs : [core.telegram.org/type/InputThemeSettings](https://core.telegram.org/type/InputThemeSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputThemeSettings`](../../constructor/inputThemeSettings/README.md) | `#8fde504f` | Theme settings |

## Signature

```tl
inputThemeSettings#8fde504f flags:# message_colors_animated:flags.2?true base_theme:BaseTheme accent_color:int outbox_accent_color:flags.3?int message_colors:flags.0?Vector<int> wallpaper:flags.1?InputWallPaper wallpaper_settings:flags.1?WallPaperSettings = InputThemeSettings;
```

## Used by

### Accepted by 2

[`account.createTheme`](../../method/account.createTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
