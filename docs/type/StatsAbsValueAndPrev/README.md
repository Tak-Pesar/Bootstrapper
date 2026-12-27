[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StatsAbsValueAndPrev

# StatsAbsValueAndPrev

Channel statistics value pair

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StatsAbsValueAndPrev/](https://tl.liveproto.dev/type/StatsAbsValueAndPrev/)
* Telegram docs : [core.telegram.org/type/StatsAbsValueAndPrev](https://core.telegram.org/type/StatsAbsValueAndPrev)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`statsAbsValueAndPrev`](../../constructor/statsAbsValueAndPrev/README.md) | `#cb43acde` | Statistics value couple; initial and final value for period of time currently in consideration |

## Signature

```tl
statsAbsValueAndPrev#cb43acde current:double previous:double = StatsAbsValueAndPrev;
```

## Used by

### Contained in 2

[`stats.broadcastStats`](../../constructor/stats.broadcastStats/README.md) , [`stats.megagroupStats`](../../constructor/stats.megagroupStats/README.md)

## Layer history

* [Layer 111](../../layer/111/README.md) : Added
