[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / peerBlocked

# peerBlocked

Information about a blocked peer

```tl
peerBlocked#e8fd8014 peer_id:Peer date:int = PeerBlocked;
```

* ID : `#e8fd8014`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/peerBlocked/](https://tl.liveproto.dev/constructor/peerBlocked/)
* Telegram docs : [core.telegram.org/constructor/peerBlocked](https://core.telegram.org/constructor/peerBlocked)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer_id` | [`Peer`](../../type/Peer/README.md) | Required | Peer ID |
| `date` | `int` | Required | When was the peer blocked |

## Type

[`PeerBlocked`](../../type/PeerBlocked/README.md)

## Related

[`updatePeerBlocked`](../../constructor/updatePeerBlocked/README.md) , [`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`folderPeer`](../../constructor/folderPeer/README.md) , [`notifyPeer`](../../constructor/notifyPeer/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md) , [`peerChat`](../../constructor/peerChat/README.md) , [`peerColor`](../../constructor/peerColor/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
