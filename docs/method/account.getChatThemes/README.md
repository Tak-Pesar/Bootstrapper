[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getChatThemes

# account.getChatThemes

Get all available chat themes

```tl
account.getChatThemes#d638de89 hash:long = account.Themes;
```

* ID : `#d638de89`
* Schema : API , Layer 233
* Added : [Layer 132](../../layer/132/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getChatThemes/](https://tl.liveproto.dev/method/account.getChatThemes/)
* Telegram docs : [core.telegram.org/method/account.getChatThemes](https://core.telegram.org/method/account.getChatThemes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`account.Themes`](../../type/account.Themes/README.md)

Constructors that can be returned : [`account.themesNotModified`](../../constructor/account.themesNotModified/README.md) , [`account.themes`](../../constructor/account.themes/README.md)

## Related

[`account.getUniqueGiftChatThemes`](../../method/account.getUniqueGiftChatThemes/README.md) , [`account.getTheme`](../../method/account.getTheme/README.md) , [`account.getThemes`](../../method/account.getThemes/README.md) , [`account.getBusinessChatLinks`](../../method/account.getBusinessChatLinks/README.md) , [`account.createTheme`](../../method/account.createTheme/README.md) , [`account.installTheme`](../../method/account.installTheme/README.md) , [`account.saveTheme`](../../method/account.saveTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Added
