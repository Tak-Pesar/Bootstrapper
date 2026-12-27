[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / peerStories

# peerStories

Stories associated to a peer

```tl
peerStories#9a35e999 flags:# peer:Peer max_read_id:flags.0?int stories:Vector<StoryItem> = PeerStories;
```

* ID : `#9a35e999`
* Schema : API , Layer 233
* Added : [Layer 164](../../layer/164/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/peerStories/](https://tl.liveproto.dev/constructor/peerStories/)
* Telegram docs : [core.telegram.org/constructor/peerStories](https://core.telegram.org/constructor/peerStories)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | The peer |
| `max_read_id` | `int` | Optional `flags.0` | If set, contains the ID of the maximum read story |
| `stories` | `Vector<`[`StoryItem`](../../type/StoryItem/README.md)`>` | Required | Stories |

## Type

[`PeerStories`](../../type/PeerStories/README.md)

## Related

[`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`folderPeer`](../../constructor/folderPeer/README.md) , [`notifyPeer`](../../constructor/notifyPeer/README.md) , [`peerBlocked`](../../constructor/peerBlocked/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md) , [`peerChat`](../../constructor/peerChat/README.md) , [`peerColor`](../../constructor/peerColor/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Added
