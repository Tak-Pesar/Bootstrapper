[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / SuggestedStarRefBots

# payments.SuggestedStarRefBots

A list of suggested mini apps with available affiliate programs

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.SuggestedStarRefBots/](https://tl.liveproto.dev/type/payments.SuggestedStarRefBots/)
* Telegram docs : [core.telegram.org/type/payments.SuggestedStarRefBots](https://core.telegram.org/type/payments.SuggestedStarRefBots)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.suggestedStarRefBots`](../../constructor/payments.suggestedStarRefBots/README.md) | `#b4d5d859` | A list of suggested mini apps with available affiliate programs |

## Signature

```tl
payments.suggestedStarRefBots#b4d5d859 flags:# count:int suggested_bots:Vector<StarRefProgram> users:Vector<User> next_offset:flags.0?string = payments.SuggestedStarRefBots;
```

## Used by

### Returned by 1

[`payments.getSuggestedStarRefBots`](../../method/payments.getSuggestedStarRefBots/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
