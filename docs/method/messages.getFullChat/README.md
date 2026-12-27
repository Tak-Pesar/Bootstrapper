[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getFullChat

# messages.getFullChat

Get full info about a basic group

```tl
messages.getFullChat#aeb00b34 chat_id:long = messages.ChatFull;
```

* ID : `#aeb00b34`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getFullChat/](https://tl.liveproto.dev/method/messages.getFullChat/)
* Telegram docs : [core.telegram.org/method/messages.getFullChat](https://core.telegram.org/method/messages.getFullChat)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chat_id` | `long` | Required | Basic group ID |

## Result

[`messages.ChatFull`](../../type/messages.ChatFull/README.md)

Constructors that can be returned : [`messages.chatFull`](../../constructor/messages.chatFull/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.getCommonChats`](../../method/messages.getCommonChats/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.getFutureChatCreatorAfterLeave`](../../method/messages.getFutureChatCreatorAfterLeave/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
