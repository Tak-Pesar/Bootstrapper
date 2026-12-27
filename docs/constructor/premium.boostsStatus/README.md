[Overview](../../README.md) / [Constructors](../../constructors.md) / [premium](../../constructors.md#premium) / boostsStatus

# premium.boostsStatus

Contains info about the current boost status of a peer

```tl
premium.boostsStatus#4959427a flags:# my_boost:flags.2?true level:int current_level_boosts:int boosts:int gift_boosts:flags.4?int next_level_boosts:flags.0?int premium_audience:flags.1?StatsPercentValue boost_url:string prepaid_giveaways:flags.3?Vector<PrepaidGiveaway> my_boost_slots:flags.2?Vector<int> = premium.BoostsStatus;
```

* ID : `#4959427a`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/premium.boostsStatus/](https://tl.liveproto.dev/constructor/premium.boostsStatus/)
* Telegram docs : [core.telegram.org/constructor/premium.boostsStatus](https://core.telegram.org/constructor/premium.boostsStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `my_boost` | `true` | Flag `flags.2` | Whether we're currently boosting this channel/supergroup, my\_boost\_slots will also be set |
| `level` | `int` | Required | The current boost level of the channel/supergroup |
| `current_level_boosts` | `int` | Required | The number of boosts acquired so far in the current level |
| `boosts` | `int` | Required | Total number of boosts acquired so far |
| `gift_boosts` | `int` | Optional `flags.4` | The number of boosts acquired from created Telegram Premium gift codes and giveaways; only returned to channel/supergroup admins |
| `next_level_boosts` | `int` | Optional `flags.0` | Total number of boosts needed to reach the next level; if absent, the next level isn't available |
| `premium_audience` | [`StatsPercentValue`](../../type/StatsPercentValue/README.md) | Optional `flags.1` | Only returned to channel/supergroup admins: contains the approximated number of Premium users subscribed to the channel/supergroup, related to the total number of subscribers |
| `boost_url` | `string` | Required | Boost deep link that can be used to boost the chat |
| `prepaid_giveaways` | `Vector<`[`PrepaidGiveaway`](../../type/PrepaidGiveaway/README.md)`>` | Optional `flags.3` | A list of prepaid giveaways available for the chat; only returned to channel/supergroup admins |
| `my_boost_slots` | `Vector<int>` | Optional `flags.2` | Indicates which of our boost slots we've assigned to this peer (populated if my\_boost is set) |

## Type

[`premium.BoostsStatus`](../../type/premium.BoostsStatus/README.md)

## Related

[`premium.boostsList`](../../constructor/premium.boostsList/README.md) , [`premium.myBoosts`](../../constructor/premium.myBoosts/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
