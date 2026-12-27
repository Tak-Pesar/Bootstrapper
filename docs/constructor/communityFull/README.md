[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / communityFull

# communityFull

```tl
communityFull#cbb7a507 flags:# id:long about:string chat_photo:Photo linked_peers:Vector<CommunityPeer> admins_count:flags.1?int kicked_count:flags.2?int peer_link_requests_pending:flags.0?int = ChatFull;
```

* ID : `#cbb7a507`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/communityFull/](https://tl.liveproto.dev/constructor/communityFull/)
* Telegram docs : [core.telegram.org/constructor/communityFull](https://core.telegram.org/constructor/communityFull)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `id` | `long` | Required |  |
| `about` | `string` | Required |  |
| `chat_photo` | [`Photo`](../../type/Photo/README.md) | Required |  |
| `linked_peers` | `Vector<`[`CommunityPeer`](../../type/CommunityPeer/README.md)`>` | Required |  |
| `admins_count` | `int` | Optional `flags.1` |  |
| `kicked_count` | `int` | Optional `flags.2` |  |
| `peer_link_requests_pending` | `int` | Optional `flags.0` |  |

## Type

[`ChatFull`](../../type/ChatFull/README.md)

Other constructors of this type : [`chatFull`](../../constructor/chatFull/README.md) , [`channelFull`](../../constructor/channelFull/README.md)

## Related

[`community`](../../constructor/community/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`communityForbidden`](../../constructor/communityForbidden/README.md) , [`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogCommunity`](../../constructor/dialogCommunity/README.md) , [`notifyCommunity`](../../constructor/notifyCommunity/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 228](../../layer/228/README.md) : Added
