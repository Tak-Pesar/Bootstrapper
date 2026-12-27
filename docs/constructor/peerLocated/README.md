[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / peerLocated

# peerLocated

Peer geolocated nearby

```tl
peerLocated#ca461b5d peer:Peer expires:int distance:int = PeerLocated;
```

* ID : `#ca461b5d`
* Schema : API , Layer 233
* Added : [Layer 102](../../layer/102/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/peerLocated/](https://tl.liveproto.dev/constructor/peerLocated/)
* Telegram docs : [core.telegram.org/constructor/peerLocated](https://core.telegram.org/constructor/peerLocated)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | Peer |
| `expires` | `int` | Required | Validity period of current data |
| `distance` | `int` | Required | Distance from the peer in meters |

## Type

[`PeerLocated`](../../type/PeerLocated/README.md)

Other constructors of this type : [`peerSelfLocated`](../../constructor/peerSelfLocated/README.md)

## Related

[`peerSelfLocated`](../../constructor/peerSelfLocated/README.md) , [`updatePeerLocated`](../../constructor/updatePeerLocated/README.md) , [`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`folderPeer`](../../constructor/folderPeer/README.md) , [`notifyPeer`](../../constructor/notifyPeer/README.md) , [`peerBlocked`](../../constructor/peerBlocked/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md)

## Layer history

* [Layer 102](../../layer/102/README.md) : Added
