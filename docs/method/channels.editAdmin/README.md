[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / editAdmin

# channels.editAdmin

Modify the admin rights of a user in a supergroup/channel

```tl
channels.editAdmin#9a98ad68 flags:# channel:InputChannel user_id:InputUser admin_rights:ChatAdminRights rank:flags.0?string = Updates;
```

* ID : `#9a98ad68`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.editAdmin/](https://tl.liveproto.dev/method/channels.editAdmin/)
* Telegram docs : [core.telegram.org/method/channels.editAdmin](https://core.telegram.org/method/channels.editAdmin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The supergroup/channel |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The ID of the user whose admin rights should be modified |
| `admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Required | The admin rights |
| `rank` | `string` | Optional `flags.0` | Indicates the role (rank) of the admin in the group: just an arbitrary string. If the flag is not set, the rank is left unchanged |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ADMINS_TOO_MUCH` | There are too many admins |
| 400 | `ADMIN_RANK_EMOJI_NOT_ALLOWED` | An admin rank cannot contain emojis |
| 400 | `ADMIN_RANK_INVALID` | The specified admin rank is invalid |
| 400 | `BOTS_TOO_MUCH` | There are too many bots in this chat/channel |
| 400 | `BOT_CHANNELS_NA` | Bots can't edit admin privileges |
| 400 | `BOT_GROUPS_BLOCKED` | This bot can't be added to groups |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_MONOFORUM_UNSUPPORTED` | Monoforums do not support this feature |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_INVITE_REQUIRED` | You do not have the rights to do this |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 406 | `FRESH_CHANGE_ADMINS_FORBIDDEN` | You were just elected admin, you can't add or modify other admins yet |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 403 | `RIGHT_FORBIDDEN` | Your admin rights do not allow you to do this |
| 400 | `USERS_TOO_MUCH` | The maximum number of users has been exceeded (to create a chat, for example) |
| 400 | `USER_BLOCKED` | User blocked |
| 403 | `USER_CHANNELS_TOO_MUCH` | One of the users you tried to add is already in too many channels/supergroups |
| 400 | `USER_CREATOR` | For channels.editAdmin: you've tried to edit the admin rights of the owner, but you're not the owner; for [channels.leaveChannel](../../method/channels.leaveChannel/README.md): you can't leave this channel, because you're its creator |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |
| 400 | `USER_KICKED` | This user was kicked from this supergroup/channel |
| 403 | `USER_NOT_MUTUAL_CONTACT` | The provided user is not a mutual contact |
| 403 | `USER_PRIVACY_RESTRICTED` | The user's privacy settings do not allow you to do this |
| 403 | `USER_RESTRICTED` | You're spamreported, you can't create channels or chats |

## Related

[`channels.getAdminLog`](../../method/channels.getAdminLog/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 104](../../layer/104/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Changed
* [Layer 42](../../layer/42/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
