[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getTheme

# account.getTheme

Get theme information

```tl
account.getTheme#3a5869ec format:string theme:InputTheme = Theme;
```

* ID : `#3a5869ec`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getTheme/](https://tl.liveproto.dev/method/account.getTheme/)
* Telegram docs : [core.telegram.org/method/account.getTheme](https://core.telegram.org/method/account.getTheme)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `format` | `string` | Required | Theme format, a string that identifies the theming engines supported by the client |
| `theme` | [`InputTheme`](../../type/InputTheme/README.md) | Required | Theme |

## Result

[`Theme`](../../type/Theme/README.md)

Constructors that can be returned : [`theme`](../../constructor/theme/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `THEME_FORMAT_INVALID` | Invalid theme format provided |
| 400 | `THEME_INVALID` | Invalid theme provided |
| 400 | `THEME_SLUG_INVALID` | The specified theme slug is invalid |

## Related

[`account.getThemes`](../../method/account.getThemes/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.getUniqueGiftChatThemes`](../../method/account.getUniqueGiftChatThemes/README.md) , [`account.createTheme`](../../method/account.createTheme/README.md) , [`account.installTheme`](../../method/account.installTheme/README.md) , [`account.saveTheme`](../../method/account.saveTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md) , [`account.uploadTheme`](../../method/account.uploadTheme/README.md)

## Layer history

* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Added
