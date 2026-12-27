[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarRefProgram

# StarRefProgram

Indo about an affiliate program offered by a bot

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarRefProgram/](https://tl.liveproto.dev/type/StarRefProgram/)
* Telegram docs : [core.telegram.org/type/StarRefProgram](https://core.telegram.org/type/StarRefProgram)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starRefProgram`](../../constructor/starRefProgram/README.md) | `#dd0c66f2` | Info about an affiliate program offered by a bot |

## Signature

```tl
starRefProgram#dd0c66f2 flags:# bot_id:long commission_permille:int duration_months:flags.0?int end_date:flags.1?int daily_revenue_per_user:flags.2?StarsAmount = StarRefProgram;
```

## Used by

### Returned by 1

[`bots.updateStarRefProgram`](../../method/bots.updateStarRefProgram/README.md)

### Contained in 2

[`payments.suggestedStarRefBots`](../../constructor/payments.suggestedStarRefBots/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
