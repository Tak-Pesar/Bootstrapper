[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / postInteractionCountersStory

# postInteractionCountersStory

Interaction counters for a story

```tl
postInteractionCountersStory#8a480e27 story_id:int views:int forwards:int reactions:int = PostInteractionCounters;
```

* ID : `#8a480e27`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/postInteractionCountersStory/](https://tl.liveproto.dev/constructor/postInteractionCountersStory/)
* Telegram docs : [core.telegram.org/constructor/postInteractionCountersStory](https://core.telegram.org/constructor/postInteractionCountersStory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `story_id` | `int` | Required | Story ID |
| `views` | `int` | Required | Number of views |
| `forwards` | `int` | Required | Number of forwards and reposts to public chats and channels |
| `reactions` | `int` | Required | Number of reactions |

## Type

[`PostInteractionCounters`](../../type/PostInteractionCounters/README.md)

Other constructors of this type : [`postInteractionCountersMessage`](../../constructor/postInteractionCountersMessage/README.md)

## Related

[`postInteractionCountersMessage`](../../constructor/postInteractionCountersMessage/README.md) , [`foundStory`](../../constructor/foundStory/README.md) , [`postAddress`](../../constructor/postAddress/README.md) , [`recentStory`](../../constructor/recentStory/README.md) , [`storyAlbum`](../../constructor/storyAlbum/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md) , [`storyView`](../../constructor/storyView/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
