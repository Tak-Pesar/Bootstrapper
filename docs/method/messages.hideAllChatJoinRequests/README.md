[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / hideAllChatJoinRequests

# messages.hideAllChatJoinRequests

Dismiss or approve all join requests related to a specific chat or channel

```tl
messages.hideAllChatJoinRequests#e085f4ea flags:# approved:flags.0?true peer:InputPeer link:flags.1?string = Updates;
```

* ID : `#e085f4ea`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.hideAllChatJoinRequests/](https://tl.liveproto.dev/method/messages.hideAllChatJoinRequests/)
* Telegram docs : [core.telegram.org/method/messages.hideAllChatJoinRequests](https://core.telegram.org/method/messages.hideAllChatJoinRequests)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `approved` | `true` | Flag `flags.0` | Whether to dismiss or approve all chat join requests |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat or channel |
| `link` | `string` | Optional `flags.1` | Only dismiss or approve join requests initiated using this invite link |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNELS_TOO_MUCH` | You have joined too many channels/supergroups |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `HIDE_REQUESTER_MISSING` | The join request was missing or was already handled |
| 400 | `INVITE_HASH_EXPIRED` | The invite link has expired |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USER_CHANNELS_TOO_MUCH` | One of the users you tried to add is already in too many channels/supergroups |

## Related

[`messages.hideChatJoinRequest`](../../method/messages.hideChatJoinRequest/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.migrateChat`](../../method/messages.migrateChat/README.md) , [`messages.addChatUser`](../../method/messages.addChatUser/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Added
