[Overview](../../README.md) / [Constructors](../../constructors.md) / [stories](../../constructors.md#stories) / stories

# stories.stories

List of stories

```tl
stories.stories#63c3dd0a flags:# count:int stories:Vector<StoryItem> pinned_to_top:flags.0?Vector<int> chats:Vector<Chat> users:Vector<User> = stories.Stories;
```

* ID : `#63c3dd0a`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stories.stories/](https://tl.liveproto.dev/constructor/stories.stories/)
* Telegram docs : [core.telegram.org/constructor/stories.stories](https://core.telegram.org/constructor/stories.stories)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `count` | `int` | Required | Total number of stories that can be fetched |
| `stories` | `Vector<`[`StoryItem`](../../type/StoryItem/README.md)`>` | Required | Stories |
| `pinned_to_top` | `Vector<int>` | Optional `flags.0` | IDs of pinned stories |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`stories.Stories`](../../type/stories.Stories/README.md)

## Related

[`stories.allStories`](../../constructor/stories.allStories/README.md) , [`stories.foundStories`](../../constructor/stories.foundStories/README.md) , [`stories.peerStories`](../../constructor/stories.peerStories/README.md) , [`stories.allStoriesNotModified`](../../constructor/stories.allStoriesNotModified/README.md)

## Layer history

* [Layer 178](../../layer/178/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
