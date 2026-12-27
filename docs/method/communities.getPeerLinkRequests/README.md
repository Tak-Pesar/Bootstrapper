[Overview](../../README.md) / [Methods](../../methods.md) / [communities](../../methods.md#communities) / getPeerLinkRequests

# communities.getPeerLinkRequests

```tl
communities.getPeerLinkRequests#93773344 community:InputChannel offset:string limit:int = communities.PeerLinkRequests;
```

* ID : `#93773344`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/communities.getPeerLinkRequests/](https://tl.liveproto.dev/method/communities.getPeerLinkRequests/)
* Telegram docs : [core.telegram.org/method/communities.getPeerLinkRequests](https://core.telegram.org/method/communities.getPeerLinkRequests)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `community` | [`InputChannel`](../../type/InputChannel/README.md) | Required |  |
| `offset` | `string` | Required |  |
| `limit` | `int` | Required |  |

## Result

[`communities.PeerLinkRequests`](../../type/communities.PeerLinkRequests/README.md)

Constructors that can be returned : [`communities.peerLinkRequests`](../../constructor/communities.peerLinkRequests/README.md)

## Related

[`communities.togglePeerLinkRequestApproval`](../../method/communities.togglePeerLinkRequestApproval/README.md) , [`communities.toggleAllPeerLinkRequestApproval`](../../method/communities.toggleAllPeerLinkRequestApproval/README.md) , [`communities.togglePeerLink`](../../method/communities.togglePeerLink/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
