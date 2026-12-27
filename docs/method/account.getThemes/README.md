[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getThemes

# account.getThemes

Get installed themes

```tl
account.getThemes#7206e458 format:string hash:long = account.Themes;
```

* ID : `#7206e458`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getThemes/](https://tl.liveproto.dev/method/account.getThemes/)
* Telegram docs : [core.telegram.org/method/account.getThemes](https://core.telegram.org/method/account.getThemes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `format` | `string` | Required | Theme format, a string that identifies the theming engines supported by the client |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`account.Themes`](../../type/account.Themes/README.md)

Constructors that can be returned : [`account.themesNotModified`](../../constructor/account.themesNotModified/README.md) , [`account.themes`](../../constructor/account.themes/README.md)

## Related

[`account.getTheme`](../../method/account.getTheme/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.getUniqueGiftChatThemes`](../../method/account.getUniqueGiftChatThemes/README.md) , [`account.createTheme`](../../method/account.createTheme/README.md) , [`account.installTheme`](../../method/account.installTheme/README.md) , [`account.saveTheme`](../../method/account.saveTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md) , [`account.uploadTheme`](../../method/account.uploadTheme/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Added
