[Overview](../../README.md) / [Constructors](../../constructors.md) / [stories](../../constructors.md#stories) / storyViewsList

# stories.storyViewsList

Reaction and view counters for a story

```tl
stories.storyViewsList#59d78fc5 flags:# count:int views_count:int forwards_count:int reactions_count:int views:Vector<StoryView> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = stories.StoryViewsList;
```

* ID : `#59d78fc5`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stories.storyViewsList/](https://tl.liveproto.dev/constructor/stories.storyViewsList/)
* Telegram docs : [core.telegram.org/constructor/stories.storyViewsList](https://core.telegram.org/constructor/stories.storyViewsList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `count` | `int` | Required | Total number of results that can be fetched |
| `views_count` | `int` | Required | Total number of story views |
| `forwards_count` | `int` | Required | Total number of story forwards/reposts |
| `reactions_count` | `int` | Required | Number of reactions that were added to the story |
| `views` | `Vector<`[`StoryView`](../../type/StoryView/README.md)`>` | Required | Story view date and reaction information |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |
| `next_offset` | `string` | Optional `flags.0` | Offset for pagination |

## Type

[`stories.StoryViewsList`](../../type/stories.StoryViewsList/README.md)

## Related

[`stories.storyReactionsList`](../../constructor/stories.storyReactionsList/README.md) , [`stories.storyViews`](../../constructor/stories.storyViews/README.md) , [`stories.canSendStoryCount`](../../constructor/stories.canSendStoryCount/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Changed
* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
