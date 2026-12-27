[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / getLeftChannels

# channels.getLeftChannels

Get a list of channels/supergroups we left, requires a takeout session, see here for more info

```tl
channels.getLeftChannels#8341ecc0 offset:int = messages.Chats;
```

* ID : `#8341ecc0`
* Schema : API , Layer 233
* Added : [Layer 81](../../layer/81/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.getLeftChannels/](https://tl.liveproto.dev/method/channels.getLeftChannels/)
* Telegram docs : [core.telegram.org/method/channels.getLeftChannels](https://core.telegram.org/method/channels.getLeftChannels)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offset` | `int` | Required | Offset for pagination |

## Result

[`messages.Chats`](../../type/messages.Chats/README.md)

Constructors that can be returned : [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `TAKEOUT_INVALID` | The specified takeout ID is invalid |
| 403 | `TAKEOUT_REQUIRED` | A takeout session needs to be initialized first, see here for more info |

## Related

[`channels.getChannels`](../../method/channels.getChannels/README.md) , [`channels.getChannelRecommendations`](../../method/channels.getChannelRecommendations/README.md) , [`channels.getFullChannel`](../../method/channels.getFullChannel/README.md) , [`channels.getInactiveChannels`](../../method/channels.getInactiveChannels/README.md) , [`channels.getAdminedPublicChannels`](../../method/channels.getAdminedPublicChannels/README.md) , [`channels.createChannel`](../../method/channels.createChannel/README.md) , [`channels.deleteChannel`](../../method/channels.deleteChannel/README.md) , [`channels.joinChannel`](../../method/channels.joinChannel/README.md)

## Layer history

* [Layer 81](../../layer/81/README.md) : Added
