[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / createTheme

# account.createTheme

Create a theme

```tl
account.createTheme#652e4400 flags:# slug:string title:string document:flags.2?InputDocument settings:flags.3?Vector<InputThemeSettings> = Theme;
```

* ID : `#652e4400`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.createTheme/](https://tl.liveproto.dev/method/account.createTheme/)
* Telegram docs : [core.telegram.org/method/account.createTheme](https://core.telegram.org/method/account.createTheme)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `slug` | `string` | Required | Unique theme ID used to generate theme deep links, can be empty to autogenerate a random ID |
| `title` | `string` | Required | Theme name |
| `document` | [`InputDocument`](../../type/InputDocument/README.md) | Optional `flags.2` | Theme file |
| `settings` | `Vector<`[`InputThemeSettings`](../../type/InputThemeSettings/README.md)`>` | Optional `flags.3` | Theme settings, multiple values can be provided for the different base themes (day/night mode, etc) |

## Result

[`Theme`](../../type/Theme/README.md)

Constructors that can be returned : [`theme`](../../constructor/theme/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `THEME_MIME_INVALID` | The theme's MIME type is invalid |
| 400 | `THEME_TITLE_INVALID` | The specified theme title is invalid |

## Related

[`account.getTheme`](../../method/account.getTheme/README.md) , [`account.getThemes`](../../method/account.getThemes/README.md) , [`account.installTheme`](../../method/account.installTheme/README.md) , [`account.saveTheme`](../../method/account.saveTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md) , [`account.uploadTheme`](../../method/account.uploadTheme/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.getUniqueGiftChatThemes`](../../method/account.getUniqueGiftChatThemes/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 107](../../layer/107/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Added
