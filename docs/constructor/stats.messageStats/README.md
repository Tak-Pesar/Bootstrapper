[Overview](../../README.md) / [Constructors](../../constructors.md) / [stats](../../constructors.md#stats) / messageStats

# stats.messageStats

Message statistics

```tl
stats.messageStats#7fe91c14 views_graph:StatsGraph reactions_by_emotion_graph:StatsGraph = stats.MessageStats;
```

* ID : `#7fe91c14`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stats.messageStats/](https://tl.liveproto.dev/constructor/stats.messageStats/)
* Telegram docs : [core.telegram.org/constructor/stats.messageStats](https://core.telegram.org/constructor/stats.messageStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `views_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Message view graph |
| `reactions_by_emotion_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | A graph containing the number of reactions on stories categorized by emotion |

## Type

[`stats.MessageStats`](../../type/stats.MessageStats/README.md)

## Related

[`stats.broadcastStats`](../../constructor/stats.broadcastStats/README.md) , [`stats.megagroupStats`](../../constructor/stats.megagroupStats/README.md) , [`stats.pollStats`](../../constructor/stats.pollStats/README.md) , [`stats.storyStats`](../../constructor/stats.storyStats/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Added
