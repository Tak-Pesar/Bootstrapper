[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputThemeSettings

# inputThemeSettings

Theme settings

```tl
inputThemeSettings#8fde504f flags:# message_colors_animated:flags.2?true base_theme:BaseTheme accent_color:int outbox_accent_color:flags.3?int message_colors:flags.0?Vector<int> wallpaper:flags.1?InputWallPaper wallpaper_settings:flags.1?WallPaperSettings = InputThemeSettings;
```

* ID : `#8fde504f`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputThemeSettings/](https://tl.liveproto.dev/constructor/inputThemeSettings/)
* Telegram docs : [core.telegram.org/constructor/inputThemeSettings](https://core.telegram.org/constructor/inputThemeSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `message_colors_animated` | `true` | Flag `flags.2` | If set, the freeform gradient fill needs to be animated on every sent message |
| `base_theme` | [`BaseTheme`](../../type/BaseTheme/README.md) | Required | Default theme on which this theme is based |
| `accent_color` | `int` | Required | Accent color, ARGB format |
| `outbox_accent_color` | `int` | Optional `flags.3` | Accent color of outgoing messages in ARGB format |
| `message_colors` | `Vector<int>` | Optional `flags.0` | The fill to be used as a background for outgoing messages, in RGB24 format. If just one or two equal colors are provided, describes a solid fill of a background. If two different colors are provided, describes the top and bottom colors of a 0-degree gradient.If three or four colors are provided, describes a freeform gradient fill of a background |
| `wallpaper` | [`InputWallPaper`](../../type/InputWallPaper/README.md) | Optional `flags.1` | [inputWallPaper](../../constructor/inputWallPaper/README.md) or [inputWallPaperSlug](../../constructor/inputWallPaperSlug/README.md) when passing wallpaper files for image or pattern wallpapers, [inputWallPaperNoFile](../../constructor/inputWallPaperNoFile/README.md) with id=0 otherwise |
| `wallpaper_settings` | [`WallPaperSettings`](../../type/WallPaperSettings/README.md) | Optional `flags.1` | Wallpaper settings |

## Type

[`InputThemeSettings`](../../type/InputThemeSettings/README.md)

## Related

[`inputTheme`](../../constructor/inputTheme/README.md) , [`themeSettings`](../../constructor/themeSettings/README.md) , [`inputChatTheme`](../../constructor/inputChatTheme/README.md) , [`inputThemeSlug`](../../constructor/inputThemeSlug/README.md) , [`inputChatThemeEmpty`](../../constructor/inputChatThemeEmpty/README.md) , [`inputPeerNotifySettings`](../../constructor/inputPeerNotifySettings/README.md) , [`inputShareThemeGift`](../../constructor/inputShareThemeGift/README.md) , [`inputChatThemeUniqueGift`](../../constructor/inputChatThemeUniqueGift/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 107](../../layer/107/README.md) : Added
