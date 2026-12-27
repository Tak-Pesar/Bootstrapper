[Overview](../../README.md) / [Constructors](../../constructors.md) / [stories](../../constructors.md#stories) / storyViews

# stories.storyViews

Reaction and view counters for a list of stories

```tl
stories.storyViews#de9eed1d views:Vector<StoryViews> users:Vector<User> = stories.StoryViews;
```

* ID : `#de9eed1d`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stories.storyViews/](https://tl.liveproto.dev/constructor/stories.storyViews/)
* Telegram docs : [core.telegram.org/constructor/stories.storyViews](https://core.telegram.org/constructor/stories.storyViews)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `views` | `Vector<`[`StoryViews`](../../type/StoryViews/README.md)`>` | Required | View date and reaction information of multiple stories |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`stories.StoryViews`](../../type/stories.StoryViews/README.md)

## Related

[`stories.storyViewsList`](../../constructor/stories.storyViewsList/README.md) , [`stories.storyReactionsList`](../../constructor/stories.storyReactionsList/README.md) , [`stories.canSendStoryCount`](../../constructor/stories.canSendStoryCount/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Added
