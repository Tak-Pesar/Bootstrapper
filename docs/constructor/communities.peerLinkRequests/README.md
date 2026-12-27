[Overview](../../README.md) / [Constructors](../../constructors.md) / [communities](../../constructors.md#communities) / peerLinkRequests

# communities.peerLinkRequests

```tl
communities.peerLinkRequests#2244afad flags:# total_count:int requests:Vector<CommunityPeerRequest> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = communities.PeerLinkRequests;
```

* ID : `#2244afad`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/communities.peerLinkRequests/](https://tl.liveproto.dev/constructor/communities.peerLinkRequests/)
* Telegram docs : [core.telegram.org/constructor/communities.peerLinkRequests](https://core.telegram.org/constructor/communities.peerLinkRequests)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `total_count` | `int` | Required |  |
| `requests` | `Vector<`[`CommunityPeerRequest`](../../type/CommunityPeerRequest/README.md)`>` | Required |  |
| `next_offset` | `string` | Optional `flags.0` |  |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required |  |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required |  |

## Type

[`communities.PeerLinkRequests`](../../type/communities.PeerLinkRequests/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
