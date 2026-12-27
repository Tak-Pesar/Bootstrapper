[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / exportedChatInviteReplaced

# messages.exportedChatInviteReplaced

The specified chat invite was replaced with another one

```tl
messages.exportedChatInviteReplaced#222600ef invite:ExportedChatInvite new_invite:ExportedChatInvite users:Vector<User> = messages.ExportedChatInvite;
```

* ID : `#222600ef`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.exportedChatInviteReplaced/](https://tl.liveproto.dev/constructor/messages.exportedChatInviteReplaced/)
* Telegram docs : [core.telegram.org/constructor/messages.exportedChatInviteReplaced](https://core.telegram.org/constructor/messages.exportedChatInviteReplaced)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `invite` | [`ExportedChatInvite`](../../type/ExportedChatInvite/README.md) | Required | The replaced chat invite |
| `new_invite` | [`ExportedChatInvite`](../../type/ExportedChatInvite/README.md) | Required | The invite that replaces the previous invite |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`messages.ExportedChatInvite`](../../type/messages.ExportedChatInvite/README.md)

Other constructors of this type : [`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md)

## Related

[`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md) , [`messages.exportedChatInvites`](../../constructor/messages.exportedChatInvites/README.md) , [`messages.chatInviteImporters`](../../constructor/messages.chatInviteImporters/README.md) , [`messages.chatAdminsWithInvites`](../../constructor/messages.chatAdminsWithInvites/README.md) , [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md) , [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatFull`](../../constructor/messages.chatFull/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
