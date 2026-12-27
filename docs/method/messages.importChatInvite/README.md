[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / importChatInvite

# messages.importChatInvite

Import a chat invite and join a private chat/supergroup/channel

```tl
messages.importChatInvite#de91436e hash:string = messages.ChatInviteJoinResult;
```

* ID : `#de91436e`
* Schema : API , Layer 233
* Added : [Layer 28](../../layer/28/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.importChatInvite/](https://tl.liveproto.dev/method/messages.importChatInvite/)
* Telegram docs : [core.telegram.org/method/messages.importChatInvite](https://core.telegram.org/method/messages.importChatInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `string` | Required | hash from a chat invite deep link |

## Result

[`messages.ChatInviteJoinResult`](../../type/messages.ChatInviteJoinResult/README.md)

Constructors that can be returned : [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNELS_TOO_MUCH` | You have joined too many channels/supergroups |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_INVALID` | Invalid chat |
| 400 | `INVITE_HASH_EMPTY` | The invite hash is empty |
| 406 | `INVITE_HASH_EXPIRED` | The invite link has expired |
| 400 | `INVITE_HASH_INVALID` | The invite hash is invalid |
| 400 | `INVITE_REQUEST_SENT` | You have successfully requested to join this chat or channel |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STARS_PAYMENT_REQUIRED` | To import this chat invite link, you must first pay for the associated Telegram Star subscription |
| 400 | `USERS_TOO_MUCH` | The maximum number of users has been exceeded (to create a chat, for example) |
| 400 | `USER_ALREADY_PARTICIPANT` | The user is already in the group |
| 400 | `USER_CHANNELS_TOO_MUCH` | One of the users you tried to add is already in too many channels/supergroups |

## Related

[`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md) , [`messages.exportChatInvite`](../../method/messages.exportChatInvite/README.md) , [`messages.deleteExportedChatInvite`](../../method/messages.deleteExportedChatInvite/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.deleteRevokedExportedChatInvites`](../../method/messages.deleteRevokedExportedChatInvites/README.md)

## Layer history

* [Layer 226](../../layer/226/README.md) : Changed
* [Layer 28](../../layer/28/README.md) : Added
