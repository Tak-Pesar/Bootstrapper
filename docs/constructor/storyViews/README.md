[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storyViews

# storyViews

Aggregated view and reaction information of a story

```tl
storyViews#8d595cd6 flags:# has_viewers:flags.1?true views_count:int forwards_count:flags.2?int reactions:flags.3?Vector<ReactionCount> reactions_count:flags.4?int recent_viewers:flags.0?Vector<long> = StoryViews;
```

* ID : `#8d595cd6`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storyViews/](https://tl.liveproto.dev/constructor/storyViews/)
* Telegram docs : [core.telegram.org/constructor/storyViews](https://core.telegram.org/constructor/storyViews)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `has_viewers` | `true` | Flag `flags.1` | If set, indicates that the viewers list is currently viewable, and was not yet deleted because the story has expired while the user didn't have a Premium account |
| `views_count` | `int` | Required | View counter of the story |
| `forwards_count` | `int` | Optional `flags.2` | Forward counter of the story |
| `reactions` | `Vector<`[`ReactionCount`](../../type/ReactionCount/README.md)`>` | Optional `flags.3` | All reactions sent to this story |
| `reactions_count` | `int` | Optional `flags.4` | Number of reactions added to the story |
| `recent_viewers` | `Vector<long>` | Optional `flags.0` | User IDs of some recent viewers of the story |

## Type

[`StoryViews`](../../type/StoryViews/README.md)

## Related

[`storyView`](../../constructor/storyView/README.md) , [`storyViewPublicForward`](../../constructor/storyViewPublicForward/README.md) , [`storyViewPublicRepost`](../../constructor/storyViewPublicRepost/README.md) , [`foundStory`](../../constructor/foundStory/README.md) , [`recentStory`](../../constructor/recentStory/README.md) , [`storyAlbum`](../../constructor/storyAlbum/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 162](../../layer/162/README.md) : Changed
* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
