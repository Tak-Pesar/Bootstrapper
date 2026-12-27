[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarsGiveawayOption

# StarsGiveawayOption

Contains info about a Telegram Star giveaway option

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarsGiveawayOption/](https://tl.liveproto.dev/type/StarsGiveawayOption/)
* Telegram docs : [core.telegram.org/type/StarsGiveawayOption](https://core.telegram.org/type/StarsGiveawayOption)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starsGiveawayOption`](../../constructor/starsGiveawayOption/README.md) | `#94ce852a` | Contains info about a Telegram Star giveaway option |

## Signature

```tl
starsGiveawayOption#94ce852a flags:# extended:flags.0?true default:flags.1?true stars:long yearly_boosts:int store_product:flags.2?string currency:string amount:long winners:Vector<StarsGiveawayWinnersOption> = StarsGiveawayOption;
```

## Used by

### Returned by 1

[`payments.getStarsGiveawayOptions`](../../method/payments.getStarsGiveawayOptions/README.md)

## Layer history

* [Layer 187](../../layer/187/README.md) : Added
