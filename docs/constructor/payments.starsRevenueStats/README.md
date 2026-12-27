[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / starsRevenueStats

# payments.starsRevenueStats

Star revenue statistics, see here for more info

```tl
payments.starsRevenueStats#6c207376 flags:# top_hours_graph:flags.0?StatsGraph revenue_graph:StatsGraph status:StarsRevenueStatus usd_rate:double = payments.StarsRevenueStats;
```

* ID : `#6c207376`
* Schema : API , Layer 233
* Added : [Layer 182](../../layer/182/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.starsRevenueStats/](https://tl.liveproto.dev/constructor/payments.starsRevenueStats/)
* Telegram docs : [core.telegram.org/constructor/payments.starsRevenueStats](https://core.telegram.org/constructor/payments.starsRevenueStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `top_hours_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Optional `flags.0` | For ad revenue statistics, ad impressions graph |
| `revenue_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Star revenue graph (number of earned stars) |
| `status` | [`StarsRevenueStatus`](../../type/StarsRevenueStatus/README.md) | Required | Current balance, current withdrawable balance and overall earned Telegram Stars |
| `usd_rate` | `double` | Required | Current conversion rate of Telegram Stars to USD |

## Type

[`payments.StarsRevenueStats`](../../type/payments.StarsRevenueStats/README.md)

## Related

[`payments.starsRevenueWithdrawalUrl`](../../constructor/payments.starsRevenueWithdrawalUrl/README.md) , [`payments.starsRevenueAdsAccountUrl`](../../constructor/payments.starsRevenueAdsAccountUrl/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md)

## Layer history

* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 182](../../layer/182/README.md) : Added
