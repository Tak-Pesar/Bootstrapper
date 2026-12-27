[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editChatDefaultBannedRights

# messages.editChatDefaultBannedRights

Edit the default banned rights of a channel/supergroup/group

```tl
messages.editChatDefaultBannedRights#a5866b41 peer:InputPeer banned_rights:ChatBannedRights = Updates;
```

* ID : `#a5866b41`
* Schema : API , Layer 233
* Added : [Layer 93](../../layer/93/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editChatDefaultBannedRights/](https://tl.liveproto.dev/method/messages.editChatDefaultBannedRights/)
* Telegram docs : [core.telegram.org/method/messages.editChatDefaultBannedRights](https://core.telegram.org/method/messages.editChatDefaultBannedRights)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer |
| `banned_rights` | [`ChatBannedRights`](../../type/ChatBannedRights/README.md) | Required | The new global rights |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BANNED_RIGHTS_INVALID` | You provided some invalid flags in the banned rights |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `UNTIL_DATE_INVALID` | Invalid until date provided |

## Related

[`messages.editChatAbout`](../../method/messages.editChatAbout/README.md) , [`messages.editChatAdmin`](../../method/messages.editChatAdmin/README.md) , [`messages.editChatCreator`](../../method/messages.editChatCreator/README.md) , [`messages.editChatPhoto`](../../method/messages.editChatPhoto/README.md) , [`messages.editChatTitle`](../../method/messages.editChatTitle/README.md) , [`messages.editChatParticipantRank`](../../method/messages.editChatParticipantRank/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md)

## Layer history

* [Layer 93](../../layer/93/README.md) : Added
