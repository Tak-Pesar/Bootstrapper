[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarsRevenueAdsAccountUrl

# payments.getStarsRevenueAdsAccountUrl

Returns a URL for a Telegram Ad platform account that can be used to set up advertisements for channel/bot in peer, paid using the Telegram Stars owned by the specified peer, see here for more info

```tl
payments.getStarsRevenueAdsAccountUrl#d1d7efc5 peer:InputPeer = payments.StarsRevenueAdsAccountUrl;
```

* ID : `#d1d7efc5`
* Schema : API , Layer 233
* Added : [Layer 183](../../layer/183/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarsRevenueAdsAccountUrl/](https://tl.liveproto.dev/method/payments.getStarsRevenueAdsAccountUrl/)
* Telegram docs : [core.telegram.org/method/payments.getStarsRevenueAdsAccountUrl](https://core.telegram.org/method/payments.getStarsRevenueAdsAccountUrl)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Channel or bot that owns the stars |

## Result

[`payments.StarsRevenueAdsAccountUrl`](../../type/payments.StarsRevenueAdsAccountUrl/README.md)

Constructors that can be returned : [`payments.starsRevenueAdsAccountUrl`](../../constructor/payments.starsRevenueAdsAccountUrl/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.getStarsRevenueWithdrawalUrl`](../../method/payments.getStarsRevenueWithdrawalUrl/README.md) , [`payments.getStarsRevenueStats`](../../method/payments.getStarsRevenueStats/README.md) , [`payments.getStarGiftWithdrawalUrl`](../../method/payments.getStarGiftWithdrawalUrl/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getStarsStatus`](../../method/payments.getStarsStatus/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md) , [`payments.getStarsTransactions`](../../method/payments.getStarsTransactions/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md)

## Layer history

* [Layer 183](../../layer/183/README.md) : Added
