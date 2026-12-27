[Overview](../../README.md) / [Constructors](../../constructors.md) / [stats](../../constructors.md#stats) / pollStats

# stats.pollStats

Statistics for a poll sent in a message

```tl
stats.pollStats#2999beed votes_graph:StatsGraph = stats.PollStats;
```

* ID : `#2999beed`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stats.pollStats/](https://tl.liveproto.dev/constructor/stats.pollStats/)
* Telegram docs : [core.telegram.org/constructor/stats.pollStats](https://core.telegram.org/constructor/stats.pollStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `votes_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | A graph containing the number of votes cast in the poll over time |

## Type

[`stats.PollStats`](../../type/stats.PollStats/README.md)

## Related

[`stats.broadcastStats`](../../constructor/stats.broadcastStats/README.md) , [`stats.megagroupStats`](../../constructor/stats.megagroupStats/README.md) , [`stats.messageStats`](../../constructor/stats.messageStats/README.md) , [`stats.storyStats`](../../constructor/stats.storyStats/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
