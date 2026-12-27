[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarGiftWithdrawalUrl

# payments.getStarGiftWithdrawalUrl

Convert a collectible gift to an NFT on the TON blockchain

```tl
payments.getStarGiftWithdrawalUrl#c8ca817b flags:# stargift:InputSavedStarGift tmp_password:bytes = payments.StarGiftWithdrawalUrl;
```

* ID : `#c8ca817b`
* Schema : API , Layer 233
* Added : [Layer 198](../../layer/198/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarGiftWithdrawalUrl/](https://tl.liveproto.dev/method/payments.getStarGiftWithdrawalUrl/)
* Telegram docs : [core.telegram.org/method/payments.getStarGiftWithdrawalUrl](https://core.telegram.org/method/payments.getStarGiftWithdrawalUrl)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `stargift` | [`InputSavedStarGift`](../../type/InputSavedStarGift/README.md) | Required | The collectible gift to export |
| `tmp_password` | `bytes` | Required |  |

## Result

[`payments.StarGiftWithdrawalUrl`](../../type/payments.StarGiftWithdrawalUrl/README.md)

Constructors that can be returned : [`payments.starGiftWithdrawalUrl`](../../constructor/payments.starGiftWithdrawalUrl/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PASSWORD_HASH_INVALID` | The provided password hash is invalid |
| 400 | `PASSWORD_TOO_FRESH_%d` | The password was modified less than 24 hours ago, try again in %d seconds |
| 400 | `SESSION_TOO_FRESH_%d` | This session was created less than 24 hours ago, try again in %d seconds |

## Related

[`payments.getStarsRevenueWithdrawalUrl`](../../method/payments.getStarsRevenueWithdrawalUrl/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.getStarsGiftOptions`](../../method/payments.getStarsGiftOptions/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Changed
* [Layer 198](../../layer/198/README.md) : Added
