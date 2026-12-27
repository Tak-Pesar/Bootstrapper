[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / applyGiftCode

# payments.applyGiftCode

Apply a Telegram Premium giftcode

```tl
payments.applyGiftCode#f6e26854 slug:string = Updates;
```

* ID : `#f6e26854`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.applyGiftCode/](https://tl.liveproto.dev/method/payments.applyGiftCode/)
* Telegram docs : [core.telegram.org/method/payments.applyGiftCode](https://core.telegram.org/method/payments.applyGiftCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `slug` | `string` | Required | The code to apply |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GIFT_SLUG_EXPIRED` | The specified gift slug has expired |
| 400 | `GIFT_SLUG_INVALID` | The specified slug is invalid |
| 420 | `PREMIUM_SUB_ACTIVE_UNTIL_%d` | You already have a premium subscription active until unixtime %d |

## Related

[`payments.checkGiftCode`](../../method/payments.checkGiftCode/README.md) , [`payments.getPremiumGiftCodeOptions`](../../method/payments.getPremiumGiftCodeOptions/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
