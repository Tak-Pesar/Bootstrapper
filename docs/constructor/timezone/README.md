[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / timezone

# timezone

Timezone information

```tl
timezone#ff9289f5 id:string name:string utc_offset:int = Timezone;
```

* ID : `#ff9289f5`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/timezone/](https://tl.liveproto.dev/constructor/timezone/)
* Telegram docs : [core.telegram.org/constructor/timezone](https://core.telegram.org/constructor/timezone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `string` | Required | Unique timezone ID |
| `name` | `string` | Required | Human-readable and localized timezone name |
| `utc_offset` | `int` | Required | UTC offset in seconds, which may be displayed in hh:mm format by the client together with the human-readable name (i.e. $name UTC -01:00) |

## Type

[`Timezone`](../../type/Timezone/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
