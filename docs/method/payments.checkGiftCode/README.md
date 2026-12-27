[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / checkGiftCode

# payments.checkGiftCode

Obtain information about a Telegram Premium giftcode

```tl
payments.checkGiftCode#8e51b4c1 slug:string = payments.CheckedGiftCode;
```

* ID : `#8e51b4c1`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.checkGiftCode/](https://tl.liveproto.dev/method/payments.checkGiftCode/)
* Telegram docs : [core.telegram.org/method/payments.checkGiftCode](https://core.telegram.org/method/payments.checkGiftCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `slug` | `string` | Required | The giftcode to check |

## Result

[`payments.CheckedGiftCode`](../../type/payments.CheckedGiftCode/README.md)

Constructors that can be returned : [`payments.checkedGiftCode`](../../constructor/payments.checkedGiftCode/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GIFT_SLUG_EXPIRED` | The specified gift slug has expired |
| 400 | `GIFT_SLUG_INVALID` | The specified slug is invalid |

## Related

[`payments.applyGiftCode`](../../method/payments.applyGiftCode/README.md) , [`payments.getPremiumGiftCodeOptions`](../../method/payments.getPremiumGiftCodeOptions/README.md) , [`payments.checkCanSendGift`](../../method/payments.checkCanSendGift/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
