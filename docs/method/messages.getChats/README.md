[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getChats

# messages.getChats

Returns chat basic info on their IDs

```tl
messages.getChats#49e9528f id:Vector<long> = messages.Chats;
```

* ID : `#49e9528f`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getChats/](https://tl.liveproto.dev/method/messages.getChats/)
* Telegram docs : [core.telegram.org/method/messages.getChats](https://core.telegram.org/method/messages.getChats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `Vector<long>` | Required | List of chat IDs |

## Result

[`messages.Chats`](../../type/messages.Chats/README.md)

Constructors that can be returned : [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getCommonChats`](../../method/messages.getCommonChats/README.md) , [`messages.getFullChat`](../../method/messages.getFullChat/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.getFutureChatCreatorAfterLeave`](../../method/messages.getFutureChatCreatorAfterLeave/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
