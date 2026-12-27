[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PeerStories

# PeerStories

Stories associated to a peer

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PeerStories/](https://tl.liveproto.dev/type/PeerStories/)
* Telegram docs : [core.telegram.org/type/PeerStories](https://core.telegram.org/type/PeerStories)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`peerStories`](../../constructor/peerStories/README.md) | `#9a35e999` | Stories associated to a peer |

## Signature

```tl
peerStories#9a35e999 flags:# peer:Peer max_read_id:flags.0?int stories:Vector<StoryItem> = PeerStories;
```

## Used by

### Contained in 4

[`channelFull`](../../constructor/channelFull/README.md) , [`stories.allStories`](../../constructor/stories.allStories/README.md) , [`stories.peerStories`](../../constructor/stories.peerStories/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Added
