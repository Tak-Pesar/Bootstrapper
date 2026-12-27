[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / chatsSlice

# messages.chatsSlice

Partial list of chats, more would have to be fetched with pagination

```tl
messages.chatsSlice#9cd81144 count:int chats:Vector<Chat> = messages.Chats;
```

* ID : `#9cd81144`
* Schema : API , Layer 233
* Added : [Layer 58](../../layer/58/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.chatsSlice/](https://tl.liveproto.dev/constructor/messages.chatsSlice/)
* Telegram docs : [core.telegram.org/constructor/messages.chatsSlice](https://core.telegram.org/constructor/messages.chatsSlice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of results that were found server-side (not all are included in chats) |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats |

## Type

[`messages.Chats`](../../type/messages.Chats/README.md)

Other constructors of this type : [`messages.chats`](../../constructor/messages.chats/README.md)

## Related

[`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatFull`](../../constructor/messages.chatFull/README.md) , [`messages.dialogsSlice`](../../constructor/messages.dialogsSlice/README.md) , [`messages.inactiveChats`](../../constructor/messages.inactiveChats/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.chatInviteImporters`](../../constructor/messages.chatInviteImporters/README.md) , [`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md) , [`messages.exportedChatInvites`](../../constructor/messages.exportedChatInvites/README.md)

## Layer history

* [Layer 61](../../layer/61/README.md) : Changed
* [Layer 58](../../layer/58/README.md) : Added
