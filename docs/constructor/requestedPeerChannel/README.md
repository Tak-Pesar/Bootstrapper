[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / requestedPeerChannel

# requestedPeerChannel

Info about a channel/supergroup, shared by a user with the currently logged in bot using [messages.sendBotRequestedPeer](../../method/messages.sendBotRequestedPeer/README.md)

```tl
requestedPeerChannel#8ba403e4 flags:# channel_id:long title:flags.0?string username:flags.1?string photo:flags.2?Photo = RequestedPeer;
```

* ID : `#8ba403e4`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/requestedPeerChannel/](https://tl.liveproto.dev/constructor/requestedPeerChannel/)
* Telegram docs : [core.telegram.org/constructor/requestedPeerChannel](https://core.telegram.org/constructor/requestedPeerChannel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `channel_id` | `long` | Required | Channel/supergroup ID |
| `title` | `string` | Optional `flags.0` | Channel/supergroup title |
| `username` | `string` | Optional `flags.1` | Channel/supergroup username |
| `photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.2` | Channel/supergroup photo |

## Type

[`RequestedPeer`](../../type/RequestedPeer/README.md)

Other constructors of this type : [`requestedPeerUser`](../../constructor/requestedPeerUser/README.md) , [`requestedPeerChat`](../../constructor/requestedPeerChat/README.md)

## Related

[`peerChannel`](../../constructor/peerChannel/README.md) , [`inputPeerChannel`](../../constructor/inputPeerChannel/README.md) , [`requestedPeerChat`](../../constructor/requestedPeerChat/README.md) , [`requestedPeerUser`](../../constructor/requestedPeerUser/README.md) , [`messageActionRequestedPeer`](../../constructor/messageActionRequestedPeer/README.md) , [`topPeerCategoryChannels`](../../constructor/topPeerCategoryChannels/README.md) , [`walletTransactionPeerChannel`](../../constructor/walletTransactionPeerChannel/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
