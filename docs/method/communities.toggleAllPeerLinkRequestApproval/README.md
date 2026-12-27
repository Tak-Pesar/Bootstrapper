[Overview](../../README.md) / [Methods](../../methods.md) / [communities](../../methods.md#communities) / toggleAllPeerLinkRequestApproval

# communities.toggleAllPeerLinkRequestApproval

```tl
communities.toggleAllPeerLinkRequestApproval#bfe3dd3d flags:# reject:flags.0?true community:InputChannel = Bool;
```

* ID : `#bfe3dd3d`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/communities.toggleAllPeerLinkRequestApproval/](https://tl.liveproto.dev/method/communities.toggleAllPeerLinkRequestApproval/)
* Telegram docs : [core.telegram.org/method/communities.toggleAllPeerLinkRequestApproval](https://core.telegram.org/method/communities.toggleAllPeerLinkRequestApproval)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `reject` | `true` | Flag `flags.0` |  |
| `community` | [`InputChannel`](../../type/InputChannel/README.md) | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`communities.togglePeerLinkRequestApproval`](../../method/communities.togglePeerLinkRequestApproval/README.md) , [`communities.togglePeerLink`](../../method/communities.togglePeerLink/README.md) , [`communities.getPeerLinkRequests`](../../method/communities.getPeerLinkRequests/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
