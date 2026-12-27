[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / ChatInviteJoinResult

# messages.ChatInviteJoinResult

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.ChatInviteJoinResult/](https://tl.liveproto.dev/type/messages.ChatInviteJoinResult/)
* Telegram docs : [core.telegram.org/type/messages.ChatInviteJoinResult](https://core.telegram.org/type/messages.ChatInviteJoinResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md) | `#445663a7` |  |
| [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md) | `#61ca29d3` |  |

## Signature

```tl
messages.chatInviteJoinResultOk#445663a7 updates:Updates = messages.ChatInviteJoinResult;
messages.chatInviteJoinResultWebView#61ca29d3 bot_id:long query_id:long users:Vector<User> = messages.ChatInviteJoinResult;
```

## Used by

### Returned by 2

[`channels.joinChannel`](../../method/channels.joinChannel/README.md) , [`messages.importChatInvite`](../../method/messages.importChatInvite/README.md)

## Layer history

* [Layer 226](../../layer/226/README.md) : Added
