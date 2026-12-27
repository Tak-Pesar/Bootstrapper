[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getCommonChats

# messages.getCommonChats

Get chats in common with a user

```tl
messages.getCommonChats#e40ca104 user_id:InputUser max_id:long limit:int = messages.Chats;
```

* ID : `#e40ca104`
* Schema : API , Layer 233
* Added : [Layer 58](../../layer/58/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getCommonChats/](https://tl.liveproto.dev/method/messages.getCommonChats/)
* Telegram docs : [core.telegram.org/method/messages.getCommonChats](https://core.telegram.org/method/messages.getCommonChats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User ID |
| `max_id` | `long` | Required | Maximum ID of chat to return (see pagination) |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`messages.Chats`](../../type/messages.Chats/README.md)

Constructors that can be returned : [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.getFullChat`](../../method/messages.getFullChat/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.getFutureChatCreatorAfterLeave`](../../method/messages.getFutureChatCreatorAfterLeave/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 58](../../layer/58/README.md) : Added
