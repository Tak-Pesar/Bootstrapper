[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / chatThemes

# account.chatThemes

Available chat themes

```tl
account.chatThemes#be098173 flags:# hash:long themes:Vector<ChatTheme> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = account.ChatThemes;
```

* ID : `#be098173`
* Schema : API , Layer 233
* Added : [Layer 132](../../layer/132/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.chatThemes/](https://tl.liveproto.dev/constructor/account.chatThemes/)
* Telegram docs : [core.telegram.org/constructor/account.chatThemes](https://core.telegram.org/constructor/account.chatThemes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `hash` | `long` | Required | Hash to pass to the method that returned this constructor, to avoid refetching the result if it hasn't changed |
| `themes` | `Vector<`[`ChatTheme`](../../type/ChatTheme/README.md)`>` | Required | Themes |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in the themes field |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the themes field |
| `next_offset` | `string` | Optional `flags.0` | Next offset for pagination |

## Type

[`account.ChatThemes`](../../type/account.ChatThemes/README.md)

Other constructors of this type : [`account.chatThemesNotModified`](../../constructor/account.chatThemesNotModified/README.md)

## Related

[`account.chatThemesNotModified`](../../constructor/account.chatThemesNotModified/README.md) , [`account.themes`](../../constructor/account.themes/README.md) , [`account.businessChatLinks`](../../constructor/account.businessChatLinks/README.md) , [`account.themesNotModified`](../../constructor/account.themesNotModified/README.md) , [`account.resolvedBusinessChatLinks`](../../constructor/account.resolvedBusinessChatLinks/README.md)

## Layer history

* [Layer 215](../../layer/215/README.md) : Changed
* [Layer 214](../../layer/214/README.md) : Added
* [Layer 134](../../layer/134/README.md) : Removed
* [Layer 132](../../layer/132/README.md) : Added
