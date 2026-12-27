[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / exportedChatInvites

# messages.exportedChatInvites

Info about chat invites exported by a certain admin

```tl
messages.exportedChatInvites#bdc62dcc count:int invites:Vector<ExportedChatInvite> users:Vector<User> = messages.ExportedChatInvites;
```

* ID : `#bdc62dcc`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.exportedChatInvites/](https://tl.liveproto.dev/constructor/messages.exportedChatInvites/)
* Telegram docs : [core.telegram.org/constructor/messages.exportedChatInvites](https://core.telegram.org/constructor/messages.exportedChatInvites)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Number of invites exported by the admin |
| `invites` | `Vector<`[`ExportedChatInvite`](../../type/ExportedChatInvite/README.md)`>` | Required | Exported invites |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Info about the admin |

## Type

[`messages.ExportedChatInvites`](../../type/messages.ExportedChatInvites/README.md)

## Related

[`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md) , [`messages.exportedChatInviteReplaced`](../../constructor/messages.exportedChatInviteReplaced/README.md) , [`messages.chatInviteImporters`](../../constructor/messages.chatInviteImporters/README.md) , [`messages.chatAdminsWithInvites`](../../constructor/messages.chatAdminsWithInvites/README.md) , [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md) , [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatFull`](../../constructor/messages.chatFull/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
