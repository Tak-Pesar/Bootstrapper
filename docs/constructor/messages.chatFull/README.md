[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / chatFull

# messages.chatFull

Full info about a channel, supergroup, gigagroup or basic group

```tl
messages.chatFull#e5d7d19c full_chat:ChatFull chats:Vector<Chat> users:Vector<User> = messages.ChatFull;
```

* ID : `#e5d7d19c`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.chatFull/](https://tl.liveproto.dev/constructor/messages.chatFull/)
* Telegram docs : [core.telegram.org/constructor/messages.chatFull](https://core.telegram.org/constructor/messages.chatFull)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `full_chat` | [`ChatFull`](../../type/ChatFull/README.md) | Required | Full info |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`messages.ChatFull`](../../type/messages.ChatFull/README.md)

## Related

[`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md) , [`messages.inactiveChats`](../../constructor/messages.inactiveChats/README.md) , [`messages.chatInviteImporters`](../../constructor/messages.chatInviteImporters/README.md) , [`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md) , [`messages.exportedChatInvites`](../../constructor/messages.exportedChatInvites/README.md) , [`messages.chatAdminsWithInvites`](../../constructor/messages.chatAdminsWithInvites/README.md) , [`messages.exportedChatInviteReplaced`](../../constructor/messages.exportedChatInviteReplaced/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
