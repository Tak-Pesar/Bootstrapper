[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / getChannelRecommendations

# channels.getChannelRecommendations

Obtain a list of similarly themed public channels, selected based on similarities in their subscriber bases

```tl
channels.getChannelRecommendations#25a71742 flags:# channel:flags.0?InputChannel = messages.Chats;
```

* ID : `#25a71742`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.getChannelRecommendations/](https://tl.liveproto.dev/method/channels.getChannelRecommendations/)
* Telegram docs : [core.telegram.org/method/channels.getChannelRecommendations](https://core.telegram.org/method/channels.getChannelRecommendations)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Optional `flags.0` | The method will return channels related to the passed channel. If not set, the method will returns channels related to channels the user has joined |

## Result

[`messages.Chats`](../../type/messages.Chats/README.md)

Constructors that can be returned : [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |

## Related

[`channels.getChannels`](../../method/channels.getChannels/README.md) , [`channels.getFullChannel`](../../method/channels.getFullChannel/README.md) , [`channels.getInactiveChannels`](../../method/channels.getInactiveChannels/README.md) , [`channels.getLeftChannels`](../../method/channels.getLeftChannels/README.md) , [`channels.getAdminedPublicChannels`](../../method/channels.getAdminedPublicChannels/README.md) , [`channels.createChannel`](../../method/channels.createChannel/README.md) , [`channels.deleteChannel`](../../method/channels.deleteChannel/README.md) , [`channels.joinChannel`](../../method/channels.joinChannel/README.md)

## Layer history

* [Layer 178](../../layer/178/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Added
