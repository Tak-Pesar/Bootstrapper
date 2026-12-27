[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getPeerMaxIDs

# stories.getPeerMaxIDs

Get compact active story summaries for a set of peers

```tl
stories.getPeerMaxIDs#78499170 id:Vector<InputPeer> = Vector<RecentStory>;
```

* ID : `#78499170`
* Schema : API , Layer 233
* Added : [Layer 164](../../layer/164/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getPeerMaxIDs/](https://tl.liveproto.dev/method/stories.getPeerMaxIDs/)
* Telegram docs : [core.telegram.org/method/stories.getPeerMaxIDs](https://core.telegram.org/method/stories.getPeerMaxIDs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | Peers whose active story summaries should be fetched |

## Result

`Vector<`[`RecentStory`](../../type/RecentStory/README.md)`>`

Constructors that can be returned : [`recentStory`](../../constructor/recentStory/README.md)

## Related

[`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md) , [`stories.togglePeerStoriesHidden`](../../method/stories.togglePeerStoriesHidden/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Added
