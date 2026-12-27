[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BusinessWorkHours

# BusinessWorkHours

Specifies a set of Telegram Business opening hours

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BusinessWorkHours/](https://tl.liveproto.dev/type/BusinessWorkHours/)
* Telegram docs : [core.telegram.org/type/BusinessWorkHours](https://core.telegram.org/type/BusinessWorkHours)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`businessWorkHours`](../../constructor/businessWorkHours/README.md) | `#8c92b098` | Specifies a set of Telegram Business opening hours |

## Signature

```tl
businessWorkHours#8c92b098 flags:# open_now:flags.0?true timezone_id:string weekly_open:Vector<BusinessWeeklyOpen> = BusinessWorkHours;
```

## Used by

### Accepted by 1

[`account.updateBusinessWorkHours`](../../method/account.updateBusinessWorkHours/README.md)

### Contained in 1

[`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
