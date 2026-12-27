[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / businessAwayMessageScheduleCustom

# businessAwayMessageScheduleCustom

Send Telegram Business away messages to users writing to us in private in the specified time span

```tl
businessAwayMessageScheduleCustom#cc4d9ecc start_date:int end_date:int = BusinessAwayMessageSchedule;
```

* ID : `#cc4d9ecc`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/businessAwayMessageScheduleCustom/](https://tl.liveproto.dev/constructor/businessAwayMessageScheduleCustom/)
* Telegram docs : [core.telegram.org/constructor/businessAwayMessageScheduleCustom](https://core.telegram.org/constructor/businessAwayMessageScheduleCustom)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `start_date` | `int` | Required | Start date (UNIX timestamp) |
| `end_date` | `int` | Required | End date (UNIX timestamp) |

## Type

[`BusinessAwayMessageSchedule`](../../type/BusinessAwayMessageSchedule/README.md)

Other constructors of this type : [`businessAwayMessageScheduleAlways`](../../constructor/businessAwayMessageScheduleAlways/README.md) , [`businessAwayMessageScheduleOutsideWorkHours`](../../constructor/businessAwayMessageScheduleOutsideWorkHours/README.md)

## Related

[`businessAwayMessageScheduleAlways`](../../constructor/businessAwayMessageScheduleAlways/README.md) , [`businessAwayMessageScheduleOutsideWorkHours`](../../constructor/businessAwayMessageScheduleOutsideWorkHours/README.md) , [`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`inputBusinessAwayMessage`](../../constructor/inputBusinessAwayMessage/README.md) , [`businessGreetingMessage`](../../constructor/businessGreetingMessage/README.md) , [`inputBusinessGreetingMessage`](../../constructor/inputBusinessGreetingMessage/README.md) , [`messageActionCustomAction`](../../constructor/messageActionCustomAction/README.md) , [`messageEntityCustomEmoji`](../../constructor/messageEntityCustomEmoji/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
