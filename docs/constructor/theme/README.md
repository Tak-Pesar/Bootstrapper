[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / theme

# theme

Theme

```tl
theme#a00e67d6 flags:# creator:flags.0?true default:flags.1?true for_chat:flags.5?true id:long access_hash:long slug:string title:string document:flags.2?Document settings:flags.3?Vector<ThemeSettings> emoticon:flags.6?string installs_count:flags.4?int = Theme;
```

* ID : `#a00e67d6`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/theme/](https://tl.liveproto.dev/constructor/theme/)
* Telegram docs : [core.telegram.org/constructor/theme](https://core.telegram.org/constructor/theme)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `creator` | `true` | Flag `flags.0` | Whether the current user is the creator of this theme |
| `default` | `true` | Flag `flags.1` | Whether this is the default theme |
| `for_chat` | `true` | Flag `flags.5` | Whether this theme is meant to be used as a chat theme |
| `id` | `long` | Required | Theme ID |
| `access_hash` | `long` | Required | Theme access hash |
| `slug` | `string` | Required | Unique theme ID |
| `title` | `string` | Required | Theme name |
| `document` | [`Document`](../../type/Document/README.md) | Optional `flags.2` | Theme |
| `settings` | `Vector<`[`ThemeSettings`](../../type/ThemeSettings/README.md)`>` | Optional `flags.3` | Theme settings |
| `emoticon` | `string` | Optional `flags.6` | Theme emoji |
| `installs_count` | `int` | Optional `flags.4` | Installation count |

## Type

[`Theme`](../../type/Theme/README.md)

## Related

[`chatTheme`](../../constructor/chatTheme/README.md) , [`inputTheme`](../../constructor/inputTheme/README.md) , [`themeSettings`](../../constructor/themeSettings/README.md) , [`updateTheme`](../../constructor/updateTheme/README.md) , [`baseThemeArctic`](../../constructor/baseThemeArctic/README.md) , [`baseThemeClassic`](../../constructor/baseThemeClassic/README.md) , [`baseThemeDay`](../../constructor/baseThemeDay/README.md) , [`baseThemeNight`](../../constructor/baseThemeNight/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 107](../../layer/107/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Added
