[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getUniqueGiftChatThemes

# account.getUniqueGiftChatThemes

Obtain all chat themes associated to owned or hosted collectible gifts

```tl
account.getUniqueGiftChatThemes#e42ce9c9 offset:string limit:int hash:long = account.ChatThemes;
```

* ID : `#e42ce9c9`
* Schema : API , Layer 233
* Added : [Layer 214](../../layer/214/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getUniqueGiftChatThemes/](https://tl.liveproto.dev/method/account.getUniqueGiftChatThemes/)
* Telegram docs : [core.telegram.org/method/account.getUniqueGiftChatThemes](https://core.telegram.org/method/account.getUniqueGiftChatThemes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offset` | `string` | Required | Offset for pagination, intially an empty string, then equal the value of the last returned [account.chatThemes](../../constructor/account.chatThemes/README.md).next\_offset (if set) |
| `limit` | `int` | Required | Maximum number of results to return, see pagination. Note that the server may return less than limit results, even if the actual number of remaining results is \>= limit, paginate to fetch them all |
| `hash` | `long` | Required | Hash from a previously returned [account.chatThemes](../../constructor/account.chatThemes/README.md) constructor, to avoid returning any result if the theme list hasn't changed |

## Result

[`account.ChatThemes`](../../type/account.ChatThemes/README.md)

Constructors that can be returned : [`account.chatThemesNotModified`](../../constructor/account.chatThemesNotModified/README.md) , [`account.chatThemes`](../../constructor/account.chatThemes/README.md)

## Related

[`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.getTheme`](../../method/account.getTheme/README.md) , [`account.getThemes`](../../method/account.getThemes/README.md) , [`account.getBusinessChatLinks`](../../method/account.getBusinessChatLinks/README.md) , [`account.createTheme`](../../method/account.createTheme/README.md) , [`account.installTheme`](../../method/account.installTheme/README.md) , [`account.saveTheme`](../../method/account.saveTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md)

## Layer history

* [Layer 215](../../layer/215/README.md) : Changed
* [Layer 214](../../layer/214/README.md) : Added
