[Overview](../../README.md) / [Constructors](../../constructors.md) / [stories](../../constructors.md#stories) / canSendStoryCount

# stories.canSendStoryCount

Contains the number of available active story slots (equal to the value of the story\_expiring\_limit\_\* client configuration parameter minus the number of currently active stories)

```tl
stories.canSendStoryCount#c387c04e count_remains:int = stories.CanSendStoryCount;
```

* ID : `#c387c04e`
* Schema : API , Layer 233
* Added : [Layer 203](../../layer/203/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stories.canSendStoryCount/](https://tl.liveproto.dev/constructor/stories.canSendStoryCount/)
* Telegram docs : [core.telegram.org/constructor/stories.canSendStoryCount](https://core.telegram.org/constructor/stories.canSendStoryCount)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count_remains` | `int` | Required | Remaining active story slots |

## Type

[`stories.CanSendStoryCount`](../../type/stories.CanSendStoryCount/README.md)

## Related

[`stories.storyViews`](../../constructor/stories.storyViews/README.md) , [`stories.storyReactionsList`](../../constructor/stories.storyReactionsList/README.md) , [`stories.storyViewsList`](../../constructor/stories.storyViewsList/README.md)

## Layer history

* [Layer 203](../../layer/203/README.md) : Added
