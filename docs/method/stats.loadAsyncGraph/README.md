[Overview](../../README.md) / [Methods](../../methods.md) / [stats](../../methods.md#stats) / loadAsyncGraph

# stats.loadAsyncGraph

Load channel statistics graph asynchronously

```tl
stats.loadAsyncGraph#621d5fa0 flags:# token:string x:flags.0?long = StatsGraph;
```

* ID : `#621d5fa0`
* Schema : API , Layer 233
* Added : [Layer 111](../../layer/111/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stats.loadAsyncGraph/](https://tl.liveproto.dev/method/stats.loadAsyncGraph/)
* Telegram docs : [core.telegram.org/method/stats.loadAsyncGraph](https://core.telegram.org/method/stats.loadAsyncGraph)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `token` | `string` | Required | Graph token from [statsGraphAsync](../../constructor/statsGraphAsync/README.md) constructor |
| `x` | `long` | Optional `flags.0` | Zoom value, if required |

## Result

[`StatsGraph`](../../type/StatsGraph/README.md)

Constructors that can be returned : [`statsGraphAsync`](../../constructor/statsGraphAsync/README.md) , [`statsGraphError`](../../constructor/statsGraphError/README.md) , [`statsGraph`](../../constructor/statsGraph/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GRAPH_EXPIRED_RELOAD` | This graph has expired, please obtain a new graph token |
| 400 | `GRAPH_INVALID_RELOAD` | Invalid graph token provided, please reload the stats and provide the updated token |
| 400 | `GRAPH_OUTDATED_RELOAD` | The graph is outdated, please get a new async token using [stats.getBroadcastStats](../../method/stats.getBroadcastStats/README.md) |

## Layer history

* [Layer 111](../../layer/111/README.md) : Added
