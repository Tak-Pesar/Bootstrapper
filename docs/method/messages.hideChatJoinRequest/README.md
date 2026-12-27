[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / hideChatJoinRequest

# messages.hideChatJoinRequest

Dismiss or approve a chat join request related to a specific chat or channel

```tl
messages.hideChatJoinRequest#7fe7e815 flags:# approved:flags.0?true peer:InputPeer user_id:InputUser = Updates;
```

* ID : `#7fe7e815`
* Schema : API , Layer 233
* Added : [Layer 134](../../layer/134/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.hideChatJoinRequest/](https://tl.liveproto.dev/method/messages.hideChatJoinRequest/)
* Telegram docs : [core.telegram.org/method/messages.hideChatJoinRequest](https://core.telegram.org/method/messages.hideChatJoinRequest)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `approved` | `true` | Flag `flags.0` | Whether to dismiss or approve the chat join request |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat or channel |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user whose join request should be dismissed or approved |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNELS_TOO_MUCH` | You have joined too many channels/supergroups |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `HIDE_REQUESTER_MISSING` | The join request was missing or was already handled |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USER_ALREADY_PARTICIPANT` | The user is already in the group |
| 403 | `USER_CHANNELS_TOO_MUCH` | One of the users you tried to add is already in too many channels/supergroups |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`messages.hideAllChatJoinRequests`](../../method/messages.hideAllChatJoinRequests/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.migrateChat`](../../method/messages.migrateChat/README.md) , [`messages.addChatUser`](../../method/messages.addChatUser/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Added
