[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getAllStories

# stories.getAllStories

Fetch the List of active (or active and hidden) stories, see here for more info on watching stories

```tl
stories.getAllStories#eeb0d625 flags:# next:flags.1?true hidden:flags.2?true state:flags.0?string = stories.AllStories;
```

* ID : `#eeb0d625`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getAllStories/](https://tl.liveproto.dev/method/stories.getAllStories/)
* Telegram docs : [core.telegram.org/method/stories.getAllStories](https://core.telegram.org/method/stories.getAllStories)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `next` | `true` | Flag `flags.1` | If next and state are both set, uses the passed state to paginate to the next results; if neither state nor next are set, fetches the initial page; if state is set and next is not set, check for changes in the active/hidden peerset, see here for more info on the full flow |
| `hidden` | `true` | Flag `flags.2` | If set, fetches the hidden active story list, otherwise fetches the active story list, see here for more info on the full flow |
| `state` | `string` | Optional `flags.0` | If next and state are both set, uses the passed state to paginate to the next results; if neither state nor next are set, fetches the initial page; if state is set and next is not set, check for changes in the active/hidden peerset, see here for more info on the full flow |

## Result

[`stories.AllStories`](../../type/stories.AllStories/README.md)

Constructors that can be returned : [`stories.allStoriesNotModified`](../../constructor/stories.allStoriesNotModified/README.md) , [`stories.allStories`](../../constructor/stories.allStories/README.md)

## Related

[`stories.getAllReadPeerStories`](../../method/stories.getAllReadPeerStories/README.md) , [`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md) , [`stories.getStoriesArchive`](../../method/stories.getStoriesArchive/README.md) , [`stories.getStoriesViews`](../../method/stories.getStoriesViews/README.md) , [`stories.getStoriesByID`](../../method/stories.getStoriesByID/README.md) , [`stories.toggleAllStoriesHidden`](../../method/stories.toggleAllStoriesHidden/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Added
