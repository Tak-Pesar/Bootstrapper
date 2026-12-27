[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / getFullChannel

# channels.getFullChannel

Get full info about a supergroup, gigagroup or channel

```tl
channels.getFullChannel#8736a09 channel:InputChannel = messages.ChatFull;
```

* ID : `#08736a09`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.getFullChannel/](https://tl.liveproto.dev/method/channels.getFullChannel/)
* Telegram docs : [core.telegram.org/method/channels.getFullChannel](https://core.telegram.org/method/channels.getFullChannel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The channel, supergroup or gigagroup to get info about |

## Result

[`messages.ChatFull`](../../type/messages.ChatFull/README.md)

Constructors that can be returned : [`messages.chatFull`](../../constructor/messages.chatFull/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHANNEL_PUBLIC_GROUP_NA` | channel/supergroup not available |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`channels.getChannels`](../../method/channels.getChannels/README.md) , [`channels.getChannelRecommendations`](../../method/channels.getChannelRecommendations/README.md) , [`channels.getInactiveChannels`](../../method/channels.getInactiveChannels/README.md) , [`channels.getLeftChannels`](../../method/channels.getLeftChannels/README.md) , [`channels.getAdminedPublicChannels`](../../method/channels.getAdminedPublicChannels/README.md) , [`channels.createChannel`](../../method/channels.createChannel/README.md) , [`channels.deleteChannel`](../../method/channels.deleteChannel/README.md) , [`channels.joinChannel`](../../method/channels.joinChannel/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
