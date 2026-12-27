[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StoryViews

# StoryViews

Aggregated view and reaction information of a story

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StoryViews/](https://tl.liveproto.dev/type/StoryViews/)
* Telegram docs : [core.telegram.org/type/StoryViews](https://core.telegram.org/type/StoryViews)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`storyViews`](../../constructor/storyViews/README.md) | `#8d595cd6` | Aggregated view and reaction information of a story |

## Signature

```tl
storyViews#8d595cd6 flags:# has_viewers:flags.1?true views_count:int forwards_count:flags.2?int reactions:flags.3?Vector<ReactionCount> reactions_count:flags.4?int recent_viewers:flags.0?Vector<long> = StoryViews;
```

## Used by

### Contained in 2

[`stories.storyViews`](../../constructor/stories.storyViews/README.md) , [`storyItem`](../../constructor/storyItem/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Added
