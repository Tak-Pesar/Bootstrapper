[Overview](../../README.md) / [Constructors](../../constructors.md) / [stats](../../constructors.md#stats) / storyStats

# stats.storyStats

Contains statistics about a story

```tl
stats.storyStats#50cd067c views_graph:StatsGraph reactions_by_emotion_graph:StatsGraph = stats.StoryStats;
```

* ID : `#50cd067c`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stats.storyStats/](https://tl.liveproto.dev/constructor/stats.storyStats/)
* Telegram docs : [core.telegram.org/constructor/stats.storyStats](https://core.telegram.org/constructor/stats.storyStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `views_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | A graph containing the number of story views and shares |
| `reactions_by_emotion_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | A bar graph containing the number of story reactions categorized by "emotion" (i.e. Positive, Negative, Other, etc...) |

## Type

[`stats.StoryStats`](../../type/stats.StoryStats/README.md)

## Related

[`stats.broadcastStats`](../../constructor/stats.broadcastStats/README.md) , [`stats.megagroupStats`](../../constructor/stats.megagroupStats/README.md) , [`stats.messageStats`](../../constructor/stats.messageStats/README.md) , [`stats.pollStats`](../../constructor/stats.pollStats/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
