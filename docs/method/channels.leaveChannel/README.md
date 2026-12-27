[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / leaveChannel

# channels.leaveChannel

Leave a channel/supergroup

```tl
channels.leaveChannel#f836aa95 channel:InputChannel = Updates;
```

* ID : `#f836aa95`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.leaveChannel/](https://tl.liveproto.dev/method/channels.leaveChannel/)
* Telegram docs : [core.telegram.org/method/channels.leaveChannel](https://core.telegram.org/method/channels.leaveChannel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel/supergroup to leave |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHANNEL_PUBLIC_GROUP_NA` | channel/supergroup not available |
| 400 | `CHAT_INVALID` | Invalid chat |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |
| 400 | `USER_CREATOR` | For [channels.editAdmin](../../method/channels.editAdmin/README.md): you've tried to edit the admin rights of the owner, but you're not the owner; for channels.leaveChannel: you can't leave this channel, because you're its creator |
| 400 | `USER_NOT_PARTICIPANT` | You're not a member of this supergroup/channel |

## Related

[`channels.createChannel`](../../method/channels.createChannel/README.md) , [`channels.deleteChannel`](../../method/channels.deleteChannel/README.md) , [`channels.getChannels`](../../method/channels.getChannels/README.md) , [`channels.joinChannel`](../../method/channels.joinChannel/README.md) , [`channels.getChannelRecommendations`](../../method/channels.getChannelRecommendations/README.md) , [`channels.getFullChannel`](../../method/channels.getFullChannel/README.md) , [`channels.getInactiveChannels`](../../method/channels.getInactiveChannels/README.md) , [`channels.getLeftChannels`](../../method/channels.getLeftChannels/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
