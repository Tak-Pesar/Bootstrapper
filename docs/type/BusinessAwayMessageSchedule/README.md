[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BusinessAwayMessageSchedule

# BusinessAwayMessageSchedule

Specifies when should the Telegram Business away messages be sent

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BusinessAwayMessageSchedule/](https://tl.liveproto.dev/type/BusinessAwayMessageSchedule/)
* Telegram docs : [core.telegram.org/type/BusinessAwayMessageSchedule](https://core.telegram.org/type/BusinessAwayMessageSchedule)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`businessAwayMessageScheduleAlways`](../../constructor/businessAwayMessageScheduleAlways/README.md) | `#c9b9e2b9` | Always send Telegram Business away messages to users writing to us in private |
| [`businessAwayMessageScheduleOutsideWorkHours`](../../constructor/businessAwayMessageScheduleOutsideWorkHours/README.md) | `#c3f2f501` | Send Telegram Business away messages to users writing to us in private outside of the configured Telegram Business working hours |
| [`businessAwayMessageScheduleCustom`](../../constructor/businessAwayMessageScheduleCustom/README.md) | `#cc4d9ecc` | Send Telegram Business away messages to users writing to us in private in the specified time span |

## Signature

```tl
businessAwayMessageScheduleAlways#c9b9e2b9 = BusinessAwayMessageSchedule;
businessAwayMessageScheduleOutsideWorkHours#c3f2f501 = BusinessAwayMessageSchedule;
businessAwayMessageScheduleCustom#cc4d9ecc start_date:int end_date:int = BusinessAwayMessageSchedule;
```

## Used by

### Contained in 2

[`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`inputBusinessAwayMessage`](../../constructor/inputBusinessAwayMessage/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
