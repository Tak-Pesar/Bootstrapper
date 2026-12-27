[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getPinnedStories

# stories.getPinnedStories

Fetch the stories pinned on a peer's profile

```tl
stories.getPinnedStories#5821a5dc peer:InputPeer offset_id:int limit:int = stories.Stories;
```

* ID : `#5821a5dc`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getPinnedStories/](https://tl.liveproto.dev/method/stories.getPinnedStories/)
* Telegram docs : [core.telegram.org/method/stories.getPinnedStories](https://core.telegram.org/method/stories.getPinnedStories)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer whose pinned stories should be fetched |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`stories.Stories`](../../type/stories.Stories/README.md)

Constructors that can be returned : [`stories.stories`](../../constructor/stories.stories/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getAllStories`](../../method/stories.getAllStories/README.md) , [`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getStoriesArchive`](../../method/stories.getStoriesArchive/README.md) , [`stories.getStoriesViews`](../../method/stories.getStoriesViews/README.md) , [`stories.getStoriesByID`](../../method/stories.getStoriesByID/README.md) , [`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md) , [`stories.deleteStories`](../../method/stories.deleteStories/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
