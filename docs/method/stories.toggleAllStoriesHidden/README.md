[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / toggleAllStoriesHidden

# stories.toggleAllStoriesHidden

Hide the active stories of a specific peer, preventing them from being displayed on the action bar on the homescreen

```tl
stories.toggleAllStoriesHidden#7c2557c4 hidden:Bool = Bool;
```

* ID : `#7c2557c4`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.toggleAllStoriesHidden/](https://tl.liveproto.dev/method/stories.toggleAllStoriesHidden/)
* Telegram docs : [core.telegram.org/method/stories.toggleAllStoriesHidden](https://core.telegram.org/method/stories.toggleAllStoriesHidden)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hidden` | [`Bool`](../../type/Bool/README.md) | Required | Whether to hide or unhide all active stories of the peer |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`stories.togglePeerStoriesHidden`](../../method/stories.togglePeerStoriesHidden/README.md) , [`stories.getAllStories`](../../method/stories.getAllStories/README.md) , [`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md) , [`stories.deleteStories`](../../method/stories.deleteStories/README.md) , [`stories.readStories`](../../method/stories.readStories/README.md) , [`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Added
