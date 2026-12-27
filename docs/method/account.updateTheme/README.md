[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateTheme

# account.updateTheme

Update theme

```tl
account.updateTheme#2bf40ccc flags:# format:string theme:InputTheme slug:flags.0?string title:flags.1?string document:flags.2?InputDocument settings:flags.3?Vector<InputThemeSettings> = Theme;
```

* ID : `#2bf40ccc`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateTheme/](https://tl.liveproto.dev/method/account.updateTheme/)
* Telegram docs : [core.telegram.org/method/account.updateTheme](https://core.telegram.org/method/account.updateTheme)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `format` | `string` | Required | Theme format, a string that identifies the theming engines supported by the client |
| `theme` | [`InputTheme`](../../type/InputTheme/README.md) | Required | Theme to update |
| `slug` | `string` | Optional `flags.0` | Unique theme ID |
| `title` | `string` | Optional `flags.1` | Theme name |
| `document` | [`InputDocument`](../../type/InputDocument/README.md) | Optional `flags.2` | Theme file |
| `settings` | `Vector<`[`InputThemeSettings`](../../type/InputThemeSettings/README.md)`>` | Optional `flags.3` | Theme settings |

## Result

[`Theme`](../../type/Theme/README.md)

Constructors that can be returned : [`theme`](../../constructor/theme/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `THEME_INVALID` | Invalid theme provided |

## Related

[`account.createTheme`](../../method/account.createTheme/README.md) , [`account.getTheme`](../../method/account.getTheme/README.md) , [`account.getThemes`](../../method/account.getThemes/README.md) , [`account.installTheme`](../../method/account.installTheme/README.md) , [`account.saveTheme`](../../method/account.saveTheme/README.md) , [`account.uploadTheme`](../../method/account.uploadTheme/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.getUniqueGiftChatThemes`](../../method/account.getUniqueGiftChatThemes/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 107](../../layer/107/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Added
