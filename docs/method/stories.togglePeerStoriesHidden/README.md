[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / togglePeerStoriesHidden

# stories.togglePeerStoriesHidden

Hide the active stories of a user, preventing them from being displayed on the action bar on the homescreen, see here for more info

```tl
stories.togglePeerStoriesHidden#bd0415c4 peer:InputPeer hidden:Bool = Bool;
```

* ID : `#bd0415c4`
* Schema : API , Layer 233
* Added : [Layer 164](../../layer/164/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.togglePeerStoriesHidden/](https://tl.liveproto.dev/method/stories.togglePeerStoriesHidden/)
* Telegram docs : [core.telegram.org/method/stories.togglePeerStoriesHidden](https://core.telegram.org/method/stories.togglePeerStoriesHidden)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer whose stories should be (un)hidden |
| `hidden` | [`Bool`](../../type/Bool/README.md) | Required | Whether to hide or unhide stories |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stories.toggleAllStoriesHidden`](../../method/stories.toggleAllStoriesHidden/README.md) , [`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md) , [`stories.deleteStories`](../../method/stories.deleteStories/README.md) , [`stories.readStories`](../../method/stories.readStories/README.md) , [`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getAllStories`](../../method/stories.getAllStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Added
