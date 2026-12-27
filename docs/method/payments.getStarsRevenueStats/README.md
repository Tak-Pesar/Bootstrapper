[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarsRevenueStats

# payments.getStarsRevenueStats

Get Telegram Star revenue statistics

```tl
payments.getStarsRevenueStats#d91ffad6 flags:# dark:flags.0?true ton:flags.1?true peer:InputPeer = payments.StarsRevenueStats;
```

* ID : `#d91ffad6`
* Schema : API , Layer 233
* Added : [Layer 182](../../layer/182/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarsRevenueStats/](https://tl.liveproto.dev/method/payments.getStarsRevenueStats/)
* Telegram docs : [core.telegram.org/method/payments.getStarsRevenueStats](https://core.telegram.org/method/payments.getStarsRevenueStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `dark` | `true` | Flag `flags.0` | Whether to enable dark theme for graph colors |
| `ton` | `true` | Flag `flags.1` | If set, fetches channel/bot ad revenue statistics in TON |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Get statistics for the specified bot, channel or ourselves ([inputPeerSelf](../../constructor/inputPeerSelf/README.md)) |

## Result

[`payments.StarsRevenueStats`](../../type/payments.StarsRevenueStats/README.md)

Constructors that can be returned : [`payments.starsRevenueStats`](../../constructor/payments.starsRevenueStats/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.getStarsRevenueWithdrawalUrl`](../../method/payments.getStarsRevenueWithdrawalUrl/README.md) , [`payments.getStarsRevenueAdsAccountUrl`](../../method/payments.getStarsRevenueAdsAccountUrl/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getStarsStatus`](../../method/payments.getStarsStatus/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md) , [`payments.getStarsTransactions`](../../method/payments.getStarsTransactions/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md)

## Layer history

* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 182](../../layer/182/README.md) : Added
