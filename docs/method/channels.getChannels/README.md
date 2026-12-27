[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / getChannels

# channels.getChannels

Get info about channels/supergroups

```tl
channels.getChannels#a7f6bbb id:Vector<InputChannel> = messages.Chats;
```

* ID : `#0a7f6bbb`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.getChannels/](https://tl.liveproto.dev/method/channels.getChannels/)
* Telegram docs : [core.telegram.org/method/channels.getChannels](https://core.telegram.org/method/channels.getChannels)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `Vector<`[`InputChannel`](../../type/InputChannel/README.md)`>` | Required | IDs of channels/supergroups to get info about |

## Result

[`messages.Chats`](../../type/messages.Chats/README.md)

Constructors that can be returned : [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |

## Related

[`channels.getChannelRecommendations`](../../method/channels.getChannelRecommendations/README.md) , [`channels.getFullChannel`](../../method/channels.getFullChannel/README.md) , [`channels.getInactiveChannels`](../../method/channels.getInactiveChannels/README.md) , [`channels.getLeftChannels`](../../method/channels.getLeftChannels/README.md) , [`channels.getAdminedPublicChannels`](../../method/channels.getAdminedPublicChannels/README.md) , [`channels.createChannel`](../../method/channels.createChannel/README.md) , [`channels.deleteChannel`](../../method/channels.deleteChannel/README.md) , [`channels.joinChannel`](../../method/channels.joinChannel/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
