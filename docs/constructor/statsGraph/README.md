[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / statsGraph

# statsGraph

Channel statistics graph

```tl
statsGraph#8ea464b6 flags:# json:DataJSON zoom_token:flags.0?string = StatsGraph;
```

* ID : `#8ea464b6`
* Schema : API , Layer 233
* Added : [Layer 111](../../layer/111/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/statsGraph/](https://tl.liveproto.dev/constructor/statsGraph/)
* Telegram docs : [core.telegram.org/constructor/statsGraph](https://core.telegram.org/constructor/statsGraph)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `json` | [`DataJSON`](../../type/DataJSON/README.md) | Required | Statistics data |
| `zoom_token` | `string` | Optional `flags.0` | Zoom token |

## Type

[`StatsGraph`](../../type/StatsGraph/README.md)

Other constructors of this type : [`statsGraphAsync`](../../constructor/statsGraphAsync/README.md) , [`statsGraphError`](../../constructor/statsGraphError/README.md)

## Related

[`statsGraphAsync`](../../constructor/statsGraphAsync/README.md) , [`statsGraphError`](../../constructor/statsGraphError/README.md) , [`statsURL`](../../constructor/statsURL/README.md) , [`statsPercentValue`](../../constructor/statsPercentValue/README.md) , [`statsDateRangeDays`](../../constructor/statsDateRangeDays/README.md) , [`statsGroupTopAdmin`](../../constructor/statsGroupTopAdmin/README.md) , [`statsGroupTopInviter`](../../constructor/statsGroupTopInviter/README.md) , [`statsGroupTopPoster`](../../constructor/statsGroupTopPoster/README.md)

## Layer history

* [Layer 111](../../layer/111/README.md) : Added
