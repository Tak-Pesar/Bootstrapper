[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / themeSettings

# themeSettings

Theme settings

```tl
themeSettings#fa58b6d4 flags:# message_colors_animated:flags.2?true base_theme:BaseTheme accent_color:int outbox_accent_color:flags.3?int message_colors:flags.0?Vector<int> wallpaper:flags.1?WallPaper = ThemeSettings;
```

* ID : `#fa58b6d4`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/themeSettings/](https://tl.liveproto.dev/constructor/themeSettings/)
* Telegram docs : [core.telegram.org/constructor/themeSettings](https://core.telegram.org/constructor/themeSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `message_colors_animated` | `true` | Flag `flags.2` | If set, the freeform gradient fill needs to be animated on every sent message |
| `base_theme` | [`BaseTheme`](../../type/BaseTheme/README.md) | Required | Base theme |
| `accent_color` | `int` | Required | Accent color, ARGB format |
| `outbox_accent_color` | `int` | Optional `flags.3` | Accent color of outgoing messages in ARGB format |
| `message_colors` | `Vector<int>` | Optional `flags.0` | The fill to be used as a background for outgoing messages, in RGB24 format. If just one or two equal colors are provided, describes a solid fill of a background. If two different colors are provided, describes the top and bottom colors of a 0-degree gradient.If three or four colors are provided, describes a freeform gradient fill of a background |
| `wallpaper` | [`WallPaper`](../../type/WallPaper/README.md) | Optional `flags.1` | Wallpaper |

## Type

[`ThemeSettings`](../../type/ThemeSettings/README.md)

## Related

[`inputThemeSettings`](../../constructor/inputThemeSettings/README.md) , [`theme`](../../constructor/theme/README.md) , [`chatTheme`](../../constructor/chatTheme/README.md) , [`codeSettings`](../../constructor/codeSettings/README.md) , [`inputTheme`](../../constructor/inputTheme/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md) , [`updateTheme`](../../constructor/updateTheme/README.md) , [`autoDownloadSettings`](../../constructor/autoDownloadSettings/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 107](../../layer/107/README.md) : Added
