[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starsRevenueStatus

# starsRevenueStatus

Describes Telegram Star revenue balances

```tl
starsRevenueStatus#febe5491 flags:# withdrawal_enabled:flags.0?true current_balance:StarsAmount available_balance:StarsAmount overall_revenue:StarsAmount next_withdrawal_at:flags.1?int = StarsRevenueStatus;
```

* ID : `#febe5491`
* Schema : API , Layer 233
* Added : [Layer 182](../../layer/182/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starsRevenueStatus/](https://tl.liveproto.dev/constructor/starsRevenueStatus/)
* Telegram docs : [core.telegram.org/constructor/starsRevenueStatus](https://core.telegram.org/constructor/starsRevenueStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `withdrawal_enabled` | `true` | Flag `flags.0` | If set, the user may withdraw up to available\_balance stars |
| `current_balance` | [`StarsAmount`](../../type/StarsAmount/README.md) | Required | Amount of not-yet-withdrawn Telegram Stars |
| `available_balance` | [`StarsAmount`](../../type/StarsAmount/README.md) | Required | Amount of withdrawable Telegram Stars |
| `overall_revenue` | [`StarsAmount`](../../type/StarsAmount/README.md) | Required | Total amount of earned Telegram Stars |
| `next_withdrawal_at` | `int` | Optional `flags.1` | Unixtime indicating when will withdrawal be available to the user. If not set, withdrawal can be started now |

## Type

[`StarsRevenueStatus`](../../type/StarsRevenueStatus/README.md)

## Related

[`updateStarsRevenueStatus`](../../constructor/updateStarsRevenueStatus/README.md) , [`contactStatus`](../../constructor/contactStatus/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`starsAmount`](../../constructor/starsAmount/README.md) , [`starsRating`](../../constructor/starsRating/README.md) , [`starsSubscription`](../../constructor/starsSubscription/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Changed
* [Layer 182](../../layer/182/README.md) : Added
