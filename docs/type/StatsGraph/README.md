[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StatsGraph

# StatsGraph

Channel statistics graph

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StatsGraph/](https://tl.liveproto.dev/type/StatsGraph/)
* Telegram docs : [core.telegram.org/type/StatsGraph](https://core.telegram.org/type/StatsGraph)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`statsGraphAsync`](../../constructor/statsGraphAsync/README.md) | `#4a27eb2d` | This channel statistics graph must be generated asynchronously using stats.loadAsyncGraph to reduce server load |
| [`statsGraphError`](../../constructor/statsGraphError/README.md) | `#bedc9822` | An error occurred while generating the statistics graph |
| [`statsGraph`](../../constructor/statsGraph/README.md) | `#8ea464b6` | Channel statistics graph |

## Signature

```tl
statsGraphAsync#4a27eb2d token:string = StatsGraph;
statsGraphError#bedc9822 error:string = StatsGraph;
statsGraph#8ea464b6 flags:# json:DataJSON zoom_token:flags.0?string = StatsGraph;
```

## Used by

### Returned by 1

[`stats.loadAsyncGraph`](../../method/stats.loadAsyncGraph/README.md)

### Contained in 6

[`payments.starsRevenueStats`](../../constructor/payments.starsRevenueStats/README.md) , [`stats.broadcastStats`](../../constructor/stats.broadcastStats/README.md) , [`stats.megagroupStats`](../../constructor/stats.megagroupStats/README.md) , [`stats.messageStats`](../../constructor/stats.messageStats/README.md) , [`stats.pollStats`](../../constructor/stats.pollStats/README.md) , [`stats.storyStats`](../../constructor/stats.storyStats/README.md)

## Layer history

* [Layer 111](../../layer/111/README.md) : Added
