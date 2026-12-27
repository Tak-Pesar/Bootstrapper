[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / communityPeer

# communityPeer

```tl
communityPeer#76141ebd flags:# can_view_history:flags.2?true visible:flags.0?Bool peer:Peer = CommunityPeer;
```

* ID : `#76141ebd`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/communityPeer/](https://tl.liveproto.dev/constructor/communityPeer/)
* Telegram docs : [core.telegram.org/constructor/communityPeer](https://core.telegram.org/constructor/communityPeer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `can_view_history` | `true` | Flag `flags.2` |  |
| `visible` | [`Bool`](../../type/Bool/README.md) | Optional `flags.0` |  |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required |  |

## Type

[`CommunityPeer`](../../type/CommunityPeer/README.md)

## Related

[`communityPeerRequest`](../../constructor/communityPeerRequest/README.md) , [`dialogPeerCommunity`](../../constructor/dialogPeerCommunity/README.md) , [`inputDialogPeerCommunity`](../../constructor/inputDialogPeerCommunity/README.md) , [`community`](../../constructor/community/README.md) , [`communityForbidden`](../../constructor/communityForbidden/README.md) , [`communityFull`](../../constructor/communityFull/README.md) , [`dialogCommunity`](../../constructor/dialogCommunity/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
