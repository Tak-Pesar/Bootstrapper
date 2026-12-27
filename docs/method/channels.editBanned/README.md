[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / editBanned

# channels.editBanned

Ban/unban/kick a user in a supergroup/channel

```tl
channels.editBanned#96e6cd81 channel:InputChannel participant:InputPeer banned_rights:ChatBannedRights = Updates;
```

* ID : `#96e6cd81`
* Schema : API , Layer 233
* Added : [Layer 68](../../layer/68/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.editBanned/](https://tl.liveproto.dev/method/channels.editBanned/)
* Telegram docs : [core.telegram.org/method/channels.editBanned](https://core.telegram.org/method/channels.editBanned)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The supergroup/channel |
| `participant` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Participant to ban |
| `banned_rights` | [`ChatBannedRights`](../../type/ChatBannedRights/README.md) | Required | The banned rights |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `BANNED_RIGHTS_INVALID` | You provided some invalid flags in the banned rights |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PARTICIPANT_ID_INVALID` | The specified participant ID is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USER_ADMIN_INVALID` | You're not an admin |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Layer history

* [Layer 126](../../layer/126/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Added
