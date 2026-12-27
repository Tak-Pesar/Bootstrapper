[Overview](../../README.md) / [Types](../../types.md) / [premium](../../types.md#premium) / BoostsStatus

# premium.BoostsStatus

Contains info about the current boost status of a peer

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/premium.BoostsStatus/](https://tl.liveproto.dev/type/premium.BoostsStatus/)
* Telegram docs : [core.telegram.org/type/premium.BoostsStatus](https://core.telegram.org/type/premium.BoostsStatus)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`premium.boostsStatus`](../../constructor/premium.boostsStatus/README.md) | `#4959427a` | Contains info about the current boost status of a peer |

## Signature

```tl
premium.boostsStatus#4959427a flags:# my_boost:flags.2?true level:int current_level_boosts:int boosts:int gift_boosts:flags.4?int next_level_boosts:flags.0?int premium_audience:flags.1?StatsPercentValue boost_url:string prepaid_giveaways:flags.3?Vector<PrepaidGiveaway> my_boost_slots:flags.2?Vector<int> = premium.BoostsStatus;
```

## Used by

### Returned by 1

[`premium.getBoostsStatus`](../../method/premium.getBoostsStatus/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
