[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarsRevenueWithdrawalUrl

# payments.getStarsRevenueWithdrawalUrl

Withdraw funds from a channel or bot's star balance

```tl
payments.getStarsRevenueWithdrawalUrl#2433dc92 flags:# ton:flags.0?true peer:InputPeer amount:flags.1?long password:InputCheckPasswordSRP = payments.StarsRevenueWithdrawalUrl;
```

* ID : `#2433dc92`
* Schema : API , Layer 233
* Added : [Layer 182](../../layer/182/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarsRevenueWithdrawalUrl/](https://tl.liveproto.dev/method/payments.getStarsRevenueWithdrawalUrl/)
* Telegram docs : [core.telegram.org/method/payments.getStarsRevenueWithdrawalUrl](https://core.telegram.org/method/payments.getStarsRevenueWithdrawalUrl)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `ton` | `true` | Flag `flags.0` | If set, withdraws channel/ad revenue in TON |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Channel or bot from which to withdraw funds |
| `amount` | `long` | Optional `flags.1` | The amount of stars or nanograms to withdraw |
| `password` | [`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md) | Required | 2FA password, see here for more info |

## Result

[`payments.StarsRevenueWithdrawalUrl`](../../type/payments.StarsRevenueWithdrawalUrl/README.md)

Constructors that can be returned : [`payments.starsRevenueWithdrawalUrl`](../../constructor/payments.starsRevenueWithdrawalUrl/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PASSWORD_HASH_INVALID` | The provided password hash is invalid |
| 400 | `PASSWORD_MISSING` | You must enable 2FA before executing this operation |
| 400 | `PASSWORD_TOO_FRESH_%d` | The password was modified less than 24 hours ago, try again in %d seconds |
| 400 | `SESSION_TOO_FRESH_%d` | This session was created less than 24 hours ago, try again in %d seconds |

## Related

[`payments.getStarGiftWithdrawalUrl`](../../method/payments.getStarGiftWithdrawalUrl/README.md) , [`payments.getStarsRevenueAdsAccountUrl`](../../method/payments.getStarsRevenueAdsAccountUrl/README.md) , [`payments.getStarsRevenueStats`](../../method/payments.getStarsRevenueStats/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getStarsStatus`](../../method/payments.getStarsStatus/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md) , [`payments.getStarsTransactions`](../../method/payments.getStarsTransactions/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md)

## Layer history

* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 182](../../layer/182/README.md) : Added
