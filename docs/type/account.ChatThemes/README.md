[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / ChatThemes

# account.ChatThemes

Available chat themes

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.ChatThemes/](https://tl.liveproto.dev/type/account.ChatThemes/)
* Telegram docs : [core.telegram.org/type/account.ChatThemes](https://core.telegram.org/type/account.ChatThemes)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.chatThemesNotModified`](../../constructor/account.chatThemesNotModified/README.md) | `#e011e1c4` | The available chat themes were not modified |
| [`account.chatThemes`](../../constructor/account.chatThemes/README.md) | `#be098173` | Available chat themes |

## Signature

```tl
account.chatThemesNotModified#e011e1c4 = account.ChatThemes;
account.chatThemes#be098173 flags:# hash:long themes:Vector<ChatTheme> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = account.ChatThemes;
```

## Used by

### Returned by 1

[`account.getUniqueGiftChatThemes`](../../method/account.getUniqueGiftChatThemes/README.md)

## Layer history

* [Layer 214](../../layer/214/README.md) : Added
* [Layer 134](../../layer/134/README.md) : Removed
* [Layer 132](../../layer/132/README.md) : Added
