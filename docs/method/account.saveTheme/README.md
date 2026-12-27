[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / saveTheme

# account.saveTheme

Save a theme

```tl
account.saveTheme#f257106c theme:InputTheme unsave:Bool = Bool;
```

* ID : `#f257106c`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.saveTheme/](https://tl.liveproto.dev/method/account.saveTheme/)
* Telegram docs : [core.telegram.org/method/account.saveTheme](https://core.telegram.org/method/account.saveTheme)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `theme` | [`InputTheme`](../../type/InputTheme/README.md) | Required | Theme to save |
| `unsave` | [`Bool`](../../type/Bool/README.md) | Required | Unsave |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `THEME_INVALID` | Invalid theme provided |

## Related

[`account.createTheme`](../../method/account.createTheme/README.md) , [`account.getTheme`](../../method/account.getTheme/README.md) , [`account.getThemes`](../../method/account.getThemes/README.md) , [`account.installTheme`](../../method/account.installTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md) , [`account.uploadTheme`](../../method/account.uploadTheme/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.getUniqueGiftChatThemes`](../../method/account.getUniqueGiftChatThemes/README.md)

## Layer history

* [Layer 105](../../layer/105/README.md) : Added
