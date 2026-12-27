[Overview](../../README.md) / [Methods](../../methods.md) / [communities](../../methods.md#communities) / togglePeerLinkRequestApproval

# communities.togglePeerLinkRequestApproval

```tl
communities.togglePeerLinkRequestApproval#8c8219a8 flags:# reject:flags.0?true community:InputChannel peer:InputPeer = Bool;
```

* ID : `#8c8219a8`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/communities.togglePeerLinkRequestApproval/](https://tl.liveproto.dev/method/communities.togglePeerLinkRequestApproval/)
* Telegram docs : [core.telegram.org/method/communities.togglePeerLinkRequestApproval](https://core.telegram.org/method/communities.togglePeerLinkRequestApproval)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `reject` | `true` | Flag `flags.0` |  |
| `community` | [`InputChannel`](../../type/InputChannel/README.md) | Required |  |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`communities.toggleAllPeerLinkRequestApproval`](../../method/communities.toggleAllPeerLinkRequestApproval/README.md) , [`communities.togglePeerLink`](../../method/communities.togglePeerLink/README.md) , [`communities.getPeerLinkRequests`](../../method/communities.getPeerLinkRequests/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
