[Overview](../../README.md) / [Types](../../types.md) / [stories](../../types.md#stories) / Stories

# stories.Stories

List of stories

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/stories.Stories/](https://tl.liveproto.dev/type/stories.Stories/)
* Telegram docs : [core.telegram.org/type/stories.Stories](https://core.telegram.org/type/stories.Stories)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stories.stories`](../../constructor/stories.stories/README.md) | `#63c3dd0a` | List of stories |

## Signature

```tl
stories.stories#63c3dd0a flags:# count:int stories:Vector<StoryItem> pinned_to_top:flags.0?Vector<int> chats:Vector<Chat> users:Vector<User> = stories.Stories;
```

## Used by

### Returned by 4

[`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md) , [`stories.getStoriesArchive`](../../method/stories.getStoriesArchive/README.md) , [`stories.getStoriesByID`](../../method/stories.getStoriesByID/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Added
