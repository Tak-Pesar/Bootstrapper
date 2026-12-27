[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / exportedChatInvite

# messages.exportedChatInvite

Info about a chat invite

```tl
messages.exportedChatInvite#1871be50 invite:ExportedChatInvite users:Vector<User> = messages.ExportedChatInvite;
```

* ID : `#1871be50`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.exportedChatInvite/](https://tl.liveproto.dev/constructor/messages.exportedChatInvite/)
* Telegram docs : [core.telegram.org/constructor/messages.exportedChatInvite](https://core.telegram.org/constructor/messages.exportedChatInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `invite` | [`ExportedChatInvite`](../../type/ExportedChatInvite/README.md) | Required | Info about the chat invite |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`messages.ExportedChatInvite`](../../type/messages.ExportedChatInvite/README.md)

Other constructors of this type : [`messages.exportedChatInviteReplaced`](../../constructor/messages.exportedChatInviteReplaced/README.md)

## Related

[`messages.exportedChatInvites`](../../constructor/messages.exportedChatInvites/README.md) , [`messages.exportedChatInviteReplaced`](../../constructor/messages.exportedChatInviteReplaced/README.md) , [`messages.chatInviteImporters`](../../constructor/messages.chatInviteImporters/README.md) , [`messages.chatAdminsWithInvites`](../../constructor/messages.chatAdminsWithInvites/README.md) , [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md) , [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatFull`](../../constructor/messages.chatFull/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
