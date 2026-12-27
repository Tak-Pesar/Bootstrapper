[Overview](../../README.md) / [Constructors](../../constructors.md) / [stories](../../constructors.md#stories) / storyReactionsList

# stories.storyReactionsList

List of peers that reacted to or intercated with a specific story

```tl
stories.storyReactionsList#aa5f789c flags:# count:int reactions:Vector<StoryReaction> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = stories.StoryReactionsList;
```

* ID : `#aa5f789c`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stories.storyReactionsList/](https://tl.liveproto.dev/constructor/stories.storyReactionsList/)
* Telegram docs : [core.telegram.org/constructor/stories.storyReactionsList](https://core.telegram.org/constructor/stories.storyReactionsList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `count` | `int` | Required | Total number of reactions matching query |
| `reactions` | `Vector<`[`StoryReaction`](../../type/StoryReaction/README.md)`>` | Required | List of peers that reacted to or interacted with a specific story |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |
| `next_offset` | `string` | Optional `flags.0` | If set, indicates the next offset to use to load more results by invoking [stories.getStoryReactionsList](../../method/stories.getStoryReactionsList/README.md) |

## Type

[`stories.StoryReactionsList`](../../type/stories.StoryReactionsList/README.md)

## Related

[`stories.storyViewsList`](../../constructor/stories.storyViewsList/README.md) , [`stories.storyViews`](../../constructor/stories.storyViews/README.md) , [`stories.canSendStoryCount`](../../constructor/stories.canSendStoryCount/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
