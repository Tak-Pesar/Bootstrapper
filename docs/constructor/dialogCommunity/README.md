[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / dialogCommunity

# dialogCommunity

```tl
dialogCommunity#f78a0973 flags:# pinned:flags.2?true community_id:long notify_settings:PeerNotifySettings = Dialog;
```

* ID : `#f78a0973`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/dialogCommunity/](https://tl.liveproto.dev/constructor/dialogCommunity/)
* Telegram docs : [core.telegram.org/constructor/dialogCommunity](https://core.telegram.org/constructor/dialogCommunity)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `pinned` | `true` | Flag `flags.2` |  |
| `community_id` | `long` | Required |  |
| `notify_settings` | [`PeerNotifySettings`](../../type/PeerNotifySettings/README.md) | Required |  |

## Type

[`Dialog`](../../type/Dialog/README.md)

Other constructors of this type : [`dialog`](../../constructor/dialog/README.md) , [`dialogFolder`](../../constructor/dialogFolder/README.md)

## Related

[`dialogPeerCommunity`](../../constructor/dialogPeerCommunity/README.md) , [`inputDialogPeerCommunity`](../../constructor/inputDialogPeerCommunity/README.md) , [`community`](../../constructor/community/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`communityForbidden`](../../constructor/communityForbidden/README.md) , [`communityFull`](../../constructor/communityFull/README.md) , [`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogFilter`](../../constructor/dialogFilter/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
