[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getStoriesArchive

# stories.getStoriesArchive

Fetch the story archive of a peer we control

```tl
stories.getStoriesArchive#b4352016 peer:InputPeer offset_id:int limit:int = stories.Stories;
```

* ID : `#b4352016`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getStoriesArchive/](https://tl.liveproto.dev/method/stories.getStoriesArchive/)
* Telegram docs : [core.telegram.org/method/stories.getStoriesArchive](https://core.telegram.org/method/stories.getStoriesArchive)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer whose archived stories should be fetched |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`stories.Stories`](../../type/stories.Stories/README.md)

Constructors that can be returned : [`stories.stories`](../../constructor/stories.stories/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getAllStories`](../../method/stories.getAllStories/README.md) , [`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md) , [`stories.getStoriesViews`](../../method/stories.getStoriesViews/README.md) , [`stories.getStoriesByID`](../../method/stories.getStoriesByID/README.md) , [`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md) , [`stories.deleteStories`](../../method/stories.deleteStories/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
