[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / inviteToChannel

# channels.inviteToChannel

Invite users to a channel/supergroup

```tl
channels.inviteToChannel#c9e33d54 channel:InputChannel users:Vector<InputUser> = messages.InvitedUsers;
```

* ID : `#c9e33d54`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.inviteToChannel/](https://tl.liveproto.dev/method/channels.inviteToChannel/)
* Telegram docs : [core.telegram.org/method/channels.inviteToChannel](https://core.telegram.org/method/channels.inviteToChannel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel/supergroup |
| `users` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Required | Users to invite |

## Result

[`messages.InvitedUsers`](../../type/messages.InvitedUsers/README.md)

Constructors that can be returned : [`messages.invitedUsers`](../../constructor/messages.invitedUsers/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOTS_TOO_MUCH` | There are too many bots in this chat/channel |
| 400 | `BOT_GROUPS_BLOCKED` | This bot can't be added to groups |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_MONOFORUM_UNSUPPORTED` | Monoforums do not support this feature |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_INVALID` | Invalid chat |
| 400 | `CHAT_MEMBER_ADD_FAILED` | Could not add participants |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `USERS_TOO_MUCH` | The maximum number of users has been exceeded (to create a chat, for example) |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |
| 400 | `USER_BLOCKED` | User blocked |
| 400 | `USER_BOT` | Bots can only be admins in channels |
| 403 | `USER_CHANNELS_TOO_MUCH` | One of the users you tried to add is already in too many channels/supergroups |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |
| 400 | `USER_KICKED` | This user was kicked from this supergroup/channel |
| 403 | `USER_NOT_MUTUAL_CONTACT` | The provided user is not a mutual contact |
| 403 | `USER_PRIVACY_RESTRICTED` | The user's privacy settings do not allow you to do this |

## Related

[`channels.createChannel`](../../method/channels.createChannel/README.md) , [`channels.deleteChannel`](../../method/channels.deleteChannel/README.md) , [`channels.getChannels`](../../method/channels.getChannels/README.md) , [`channels.joinChannel`](../../method/channels.joinChannel/README.md) , [`channels.leaveChannel`](../../method/channels.leaveChannel/README.md) , [`channels.getChannelRecommendations`](../../method/channels.getChannelRecommendations/README.md) , [`channels.getFullChannel`](../../method/channels.getFullChannel/README.md) , [`channels.getInactiveChannels`](../../method/channels.getInactiveChannels/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
