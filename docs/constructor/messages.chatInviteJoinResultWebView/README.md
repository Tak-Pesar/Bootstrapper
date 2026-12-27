[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / chatInviteJoinResultWebView

# messages.chatInviteJoinResultWebView

```tl
messages.chatInviteJoinResultWebView#61ca29d3 bot_id:long query_id:long users:Vector<User> = messages.ChatInviteJoinResult;
```

* ID : `#61ca29d3`
* Schema : API , Layer 233
* Added : [Layer 226](../../layer/226/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.chatInviteJoinResultWebView/](https://tl.liveproto.dev/constructor/messages.chatInviteJoinResultWebView/)
* Telegram docs : [core.telegram.org/constructor/messages.chatInviteJoinResultWebView](https://core.telegram.org/constructor/messages.chatInviteJoinResultWebView)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot_id` | `long` | Required |  |
| `query_id` | `long` | Required |  |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required |  |

## Type

[`messages.ChatInviteJoinResult`](../../type/messages.ChatInviteJoinResult/README.md)

Other constructors of this type : [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md)

## Related

[`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md) , [`messages.chatInviteImporters`](../../constructor/messages.chatInviteImporters/README.md) , [`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md) , [`messages.exportedChatInvites`](../../constructor/messages.exportedChatInvites/README.md) , [`messages.chatAdminsWithInvites`](../../constructor/messages.chatAdminsWithInvites/README.md) , [`messages.exportedChatInviteReplaced`](../../constructor/messages.exportedChatInviteReplaced/README.md) , [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.botResults`](../../constructor/messages.botResults/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Changed
* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 226](../../layer/226/README.md) : Added
