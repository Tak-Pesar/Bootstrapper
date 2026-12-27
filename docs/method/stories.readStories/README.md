[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / readStories

# stories.readStories

Mark all stories up to a certain ID as read, for a given peer; will emit an [updateReadStories](../../constructor/updateReadStories/README.md) update to all logged-in sessions

```tl
stories.readStories#a556dac8 peer:InputPeer max_id:int = Vector<int>;
```

* ID : `#a556dac8`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.readStories/](https://tl.liveproto.dev/method/stories.readStories/)
* Telegram docs : [core.telegram.org/method/stories.readStories](https://core.telegram.org/method/stories.readStories)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer whose stories should be marked as read |
| `max_id` | `int` | Required | Mark all stories up to and including this ID as read |

## Result

`Vector<int>`

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MAX_ID_INVALID` | The provided max ID is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STORIES_NEVER_CREATED` | This peer hasn't ever posted any stories |

## Related

[`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md) , [`stories.deleteStories`](../../method/stories.deleteStories/README.md) , [`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getAllStories`](../../method/stories.getAllStories/README.md) , [`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md) , [`stories.getStoriesArchive`](../../method/stories.getStoriesArchive/README.md) , [`stories.getStoriesViews`](../../method/stories.getStoriesViews/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
