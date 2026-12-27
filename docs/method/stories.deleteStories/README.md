[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / deleteStories

# stories.deleteStories

Deletes some posted stories

```tl
stories.deleteStories#ae59db5f peer:InputPeer id:Vector<int> = Vector<int>;
```

* ID : `#ae59db5f`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.deleteStories/](https://tl.liveproto.dev/method/stories.deleteStories/)
* Telegram docs : [core.telegram.org/method/stories.deleteStories](https://core.telegram.org/method/stories.deleteStories)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Channel/user from where to delete stories |
| `id` | `Vector<int>` | Required | IDs of stories to delete |

## Result

`Vector<int>`

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `BOT_ACCESS_FORBIDDEN` | The specified method can be used over a business connection for some operations, but the specified query attempted an operation that is not allowed over a business connection |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STORY_ID_EMPTY` | You specified no story IDs |

## Related

[`stories.readStories`](../../method/stories.readStories/README.md) , [`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getAllStories`](../../method/stories.getAllStories/README.md) , [`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md) , [`stories.getStoriesArchive`](../../method/stories.getStoriesArchive/README.md) , [`stories.getStoriesViews`](../../method/stories.getStoriesViews/README.md) , [`stories.getStoriesByID`](../../method/stories.getStoriesByID/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
