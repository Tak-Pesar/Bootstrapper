[Overview](../../README.md) / [Constructors](../../constructors.md) / [stories](../../constructors.md#stories) / foundStories

# stories.foundStories

Stories found using global story search

```tl
stories.foundStories#e2de7737 flags:# count:int stories:Vector<FoundStory> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = stories.FoundStories;
```

* ID : `#e2de7737`
* Schema : API , Layer 233
* Added : [Layer 182](../../layer/182/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stories.foundStories/](https://tl.liveproto.dev/constructor/stories.foundStories/)
* Telegram docs : [core.telegram.org/constructor/stories.foundStories](https://core.telegram.org/constructor/stories.foundStories)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `count` | `int` | Required | Total number of results found for the query |
| `stories` | `Vector<`[`FoundStory`](../../type/FoundStory/README.md)`>` | Required | Matching stories |
| `next_offset` | `string` | Optional `flags.0` | Offset used to fetch the next page, if not set this is the final page |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`stories.FoundStories`](../../type/stories.FoundStories/README.md)

## Related

[`stories.stories`](../../constructor/stories.stories/README.md) , [`stories.allStories`](../../constructor/stories.allStories/README.md) , [`stories.peerStories`](../../constructor/stories.peerStories/README.md) , [`stories.allStoriesNotModified`](../../constructor/stories.allStoriesNotModified/README.md)

## Layer history

* [Layer 182](../../layer/182/README.md) : Added
