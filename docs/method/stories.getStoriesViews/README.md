[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getStoriesViews

# stories.getStoriesViews

Obtain info about the view count, forward count, reactions and recent viewers of one or more stories

```tl
stories.getStoriesViews#28e16cc8 peer:InputPeer id:Vector<int> = stories.StoryViews;
```

* ID : `#28e16cc8`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getStoriesViews/](https://tl.liveproto.dev/method/stories.getStoriesViews/)
* Telegram docs : [core.telegram.org/method/stories.getStoriesViews](https://core.telegram.org/method/stories.getStoriesViews)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer whose stories should be fetched |
| `id` | `Vector<int>` | Required | Story IDs |

## Result

[`stories.StoryViews`](../../type/stories.StoryViews/README.md)

Constructors that can be returned : [`stories.storyViews`](../../constructor/stories.storyViews/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STORY_ID_EMPTY` | You specified no story IDs |

## Related

[`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getAllStories`](../../method/stories.getAllStories/README.md) , [`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md) , [`stories.getStoriesArchive`](../../method/stories.getStoriesArchive/README.md) , [`stories.getStoriesByID`](../../method/stories.getStoriesByID/README.md) , [`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md) , [`stories.deleteStories`](../../method/stories.deleteStories/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
