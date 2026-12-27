[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getRecentLocations

# messages.getRecentLocations

Get all recent live locations sent to a specific chat: returns up to 1 location message ([messageMediaGeoLive](../../constructor/messageMediaGeoLive/README.md)) per chat participant

```tl
messages.getRecentLocations#702a40e0 peer:InputPeer limit:int hash:long = messages.Messages;
```

* ID : `#702a40e0`
* Schema : API , Layer 233
* Added : [Layer 72](../../layer/72/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getRecentLocations/](https://tl.liveproto.dev/method/messages.getRecentLocations/)
* Telegram docs : [core.telegram.org/method/messages.getRecentLocations](https://core.telegram.org/method/messages.getRecentLocations)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Target group or private chat |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Related

[`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md) , [`messages.getRecentStickers`](../../method/messages.getRecentStickers/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.clearRecentStickers`](../../method/messages.clearRecentStickers/README.md) , [`messages.saveRecentSticker`](../../method/messages.saveRecentSticker/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Added
