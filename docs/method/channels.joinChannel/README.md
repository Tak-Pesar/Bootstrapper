[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / joinChannel

# channels.joinChannel

Join a channel/supergroup

```tl
channels.joinChannel#7f6a1e22 channel:InputChannel = messages.ChatInviteJoinResult;
```

* ID : `#7f6a1e22`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.joinChannel/](https://tl.liveproto.dev/method/channels.joinChannel/)
* Telegram docs : [core.telegram.org/method/channels.joinChannel](https://core.telegram.org/method/channels.joinChannel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel/supergroup to join |

## Result

[`messages.ChatInviteJoinResult`](../../type/messages.ChatInviteJoinResult/README.md)

Constructors that can be returned : [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNELS_TOO_MUCH` | You have joined too many channels/supergroups |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_MONOFORUM_UNSUPPORTED` | Monoforums do not support this feature |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_INVALID` | Invalid chat |
| 420 | `FROZEN_METHOD_INVALID` | The current account is frozen, and thus cannot execute the specified action |
| 400 | `INVITE_HASH_EMPTY` | The invite hash is empty |
| 406 | `INVITE_HASH_EXPIRED` | The invite link has expired |
| 400 | `INVITE_HASH_INVALID` | The invite hash is invalid |
| 400 | `INVITE_REQUEST_SENT` | You have successfully requested to join this chat or channel |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USERS_TOO_MUCH` | The maximum number of users has been exceeded (to create a chat, for example) |
| 400 | `USER_ALREADY_PARTICIPANT` | The user is already in the group |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |
| 400 | `USER_CHANNELS_TOO_MUCH` | One of the users you tried to add is already in too many channels/supergroups |

## Related

[`channels.createChannel`](../../method/channels.createChannel/README.md) , [`channels.deleteChannel`](../../method/channels.deleteChannel/README.md) , [`channels.getChannels`](../../method/channels.getChannels/README.md) , [`channels.leaveChannel`](../../method/channels.leaveChannel/README.md) , [`channels.getChannelRecommendations`](../../method/channels.getChannelRecommendations/README.md) , [`channels.getFullChannel`](../../method/channels.getFullChannel/README.md) , [`channels.getInactiveChannels`](../../method/channels.getInactiveChannels/README.md) , [`channels.getLeftChannels`](../../method/channels.getLeftChannels/README.md)

## Layer history

* [Layer 235](../../layer/235/README.md) : Changed
* [Layer 226](../../layer/226/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
