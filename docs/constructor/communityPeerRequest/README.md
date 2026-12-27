[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / communityPeerRequest

# communityPeerRequest

```tl
communityPeerRequest#7beafa85 flags:# visible:flags.0?true peer:Peer requested_by:long date:int = CommunityPeerRequest;
```

* ID : `#7beafa85`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/communityPeerRequest/](https://tl.liveproto.dev/constructor/communityPeerRequest/)
* Telegram docs : [core.telegram.org/constructor/communityPeerRequest](https://core.telegram.org/constructor/communityPeerRequest)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `visible` | `true` | Flag `flags.0` |  |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required |  |
| `requested_by` | `long` | Required |  |
| `date` | `int` | Required |  |

## Type

[`CommunityPeerRequest`](../../type/CommunityPeerRequest/README.md)

## Related

[`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogPeerCommunity`](../../constructor/dialogPeerCommunity/README.md) , [`inputDialogPeerCommunity`](../../constructor/inputDialogPeerCommunity/README.md) , [`buttonTypeRequestPeer`](../../constructor/buttonTypeRequestPeer/README.md) , [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md) , [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md) , [`community`](../../constructor/community/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
