[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getAlbumStories

# stories.getAlbumStories

Get stories in a story album

```tl
stories.getAlbumStories#ac806d61 peer:InputPeer album_id:int offset:int limit:int = stories.Stories;
```

* ID : `#ac806d61`
* Schema : API , Layer 233
* Added : [Layer 211](../../layer/211/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getAlbumStories/](https://tl.liveproto.dev/method/stories.getAlbumStories/)
* Telegram docs : [core.telegram.org/method/stories.getAlbumStories](https://core.telegram.org/method/stories.getAlbumStories)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the album is posted |
| `album_id` | `int` | Required | ID of the album |
| `offset` | `int` | Required | Offset for pagination |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`stories.Stories`](../../type/stories.Stories/README.md)

Constructors that can be returned : [`stories.stories`](../../constructor/stories.stories/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stories.getAlbums`](../../method/stories.getAlbums/README.md) , [`stories.getAllStories`](../../method/stories.getAllStories/README.md) , [`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md) , [`stories.getStoriesArchive`](../../method/stories.getStoriesArchive/README.md) , [`stories.getStoriesViews`](../../method/stories.getStoriesViews/README.md) , [`stories.getStoriesByID`](../../method/stories.getStoriesByID/README.md) , [`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
