[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getStoriesByID

# stories.getStoriesByID

Obtain full info about a set of stories by their IDs

```tl
stories.getStoriesByID#5774ca74 peer:InputPeer id:Vector<int> = stories.Stories;
```

* ID : `#5774ca74`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getStoriesByID/](https://tl.liveproto.dev/method/stories.getStoriesByID/)
* Telegram docs : [core.telegram.org/method/stories.getStoriesByID](https://core.telegram.org/method/stories.getStoriesByID)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the stories were posted |
| `id` | `Vector<int>` | Required | Story IDs |

## Result

[`stories.Stories`](../../type/stories.Stories/README.md)

Constructors that can be returned : [`stories.stories`](../../constructor/stories.stories/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STORIES_NEVER_CREATED` | This peer hasn't ever posted any stories |
| 400 | `STORY_ID_EMPTY` | You specified no story IDs |

## Related

[`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getAllStories`](../../method/stories.getAllStories/README.md) , [`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md) , [`stories.getStoriesArchive`](../../method/stories.getStoriesArchive/README.md) , [`stories.getStoriesViews`](../../method/stories.getStoriesViews/README.md) , [`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md) , [`stories.deleteStories`](../../method/stories.deleteStories/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
