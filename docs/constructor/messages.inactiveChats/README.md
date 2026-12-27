[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / inactiveChats

# messages.inactiveChats

Inactive chat list

```tl
messages.inactiveChats#a927fec5 dates:Vector<int> chats:Vector<Chat> users:Vector<User> = messages.InactiveChats;
```

* ID : `#a927fec5`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.inactiveChats/](https://tl.liveproto.dev/constructor/messages.inactiveChats/)
* Telegram docs : [core.telegram.org/constructor/messages.inactiveChats](https://core.telegram.org/constructor/messages.inactiveChats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `dates` | `Vector<int>` | Required | When was the chat last active |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chat list |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the chat list |

## Type

[`messages.InactiveChats`](../../type/messages.InactiveChats/README.md)

## Related

[`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatFull`](../../constructor/messages.chatFull/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md) , [`messages.chatInviteImporters`](../../constructor/messages.chatInviteImporters/README.md) , [`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md) , [`messages.exportedChatInvites`](../../constructor/messages.exportedChatInvites/README.md) , [`messages.chatAdminsWithInvites`](../../constructor/messages.chatAdminsWithInvites/README.md) , [`messages.exportedChatInviteReplaced`](../../constructor/messages.exportedChatInviteReplaced/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
