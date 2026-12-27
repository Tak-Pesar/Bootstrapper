[Overview](../../README.md) / [Methods](../../methods.md) / [communities](../../methods.md#communities) / togglePeerLink

# communities.togglePeerLink

```tl
communities.togglePeerLink#736dcfea flags:# visible:flags.0?true hidden:flags.1?true deleted:flags.2?true community:InputChannel peer:InputPeer = Bool;
```

* ID : `#736dcfea`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/communities.togglePeerLink/](https://tl.liveproto.dev/method/communities.togglePeerLink/)
* Telegram docs : [core.telegram.org/method/communities.togglePeerLink](https://core.telegram.org/method/communities.togglePeerLink)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `visible` | `true` | Flag `flags.0` |  |
| `hidden` | `true` | Flag `flags.1` |  |
| `deleted` | `true` | Flag `flags.2` |  |
| `community` | [`InputChannel`](../../type/InputChannel/README.md) | Required |  |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`communities.togglePeerLinkRequestApproval`](../../method/communities.togglePeerLinkRequestApproval/README.md) , [`communities.toggleAllPeerLinkRequestApproval`](../../method/communities.toggleAllPeerLinkRequestApproval/README.md) , [`communities.getPeerLinkRequests`](../../method/communities.getPeerLinkRequests/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
