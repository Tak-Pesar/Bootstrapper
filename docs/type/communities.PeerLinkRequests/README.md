[Overview](../../README.md) / [Types](../../types.md) / [communities](../../types.md#communities) / PeerLinkRequests

# communities.PeerLinkRequests

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/communities.PeerLinkRequests/](https://tl.liveproto.dev/type/communities.PeerLinkRequests/)
* Telegram docs : [core.telegram.org/type/communities.PeerLinkRequests](https://core.telegram.org/type/communities.PeerLinkRequests)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`communities.peerLinkRequests`](../../constructor/communities.peerLinkRequests/README.md) | `#2244afad` |  |

## Signature

```tl
communities.peerLinkRequests#2244afad flags:# total_count:int requests:Vector<CommunityPeerRequest> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = communities.PeerLinkRequests;
```

## Used by

### Returned by 1

[`communities.getPeerLinkRequests`](../../method/communities.getPeerLinkRequests/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
