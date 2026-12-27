[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / sendAsPeer

# sendAsPeer

Indicates a peer that can be used to send messages

```tl
sendAsPeer#b81c7034 flags:# premium_required:flags.0?true peer:Peer = SendAsPeer;
```

* ID : `#b81c7034`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/sendAsPeer/](https://tl.liveproto.dev/constructor/sendAsPeer/)
* Telegram docs : [core.telegram.org/constructor/sendAsPeer](https://core.telegram.org/constructor/sendAsPeer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `premium_required` | `true` | Flag `flags.0` | Whether a Telegram Premium account is required to send messages as this peer |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | Peer |

## Type

[`SendAsPeer`](../../type/SendAsPeer/README.md)

## Related

[`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`folderPeer`](../../constructor/folderPeer/README.md) , [`notifyPeer`](../../constructor/notifyPeer/README.md) , [`peerBlocked`](../../constructor/peerBlocked/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md) , [`peerChat`](../../constructor/peerChat/README.md) , [`peerColor`](../../constructor/peerColor/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
