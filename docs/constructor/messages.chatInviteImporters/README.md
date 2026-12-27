[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / chatInviteImporters

# messages.chatInviteImporters

Info about the users that joined the chat using a specific chat invite

```tl
messages.chatInviteImporters#81b6b00a count:int importers:Vector<ChatInviteImporter> users:Vector<User> = messages.ChatInviteImporters;
```

* ID : `#81b6b00a`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.chatInviteImporters/](https://tl.liveproto.dev/constructor/messages.chatInviteImporters/)
* Telegram docs : [core.telegram.org/constructor/messages.chatInviteImporters](https://core.telegram.org/constructor/messages.chatInviteImporters)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Number of users that joined |
| `importers` | `Vector<`[`ChatInviteImporter`](../../type/ChatInviteImporter/README.md)`>` | Required | The users that joined |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | The users that joined |

## Type

[`messages.ChatInviteImporters`](../../type/messages.ChatInviteImporters/README.md)

## Related

[`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md) , [`messages.exportedChatInvites`](../../constructor/messages.exportedChatInvites/README.md) , [`messages.chatAdminsWithInvites`](../../constructor/messages.chatAdminsWithInvites/README.md) , [`messages.exportedChatInviteReplaced`](../../constructor/messages.exportedChatInviteReplaced/README.md) , [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md) , [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatFull`](../../constructor/messages.chatFull/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
