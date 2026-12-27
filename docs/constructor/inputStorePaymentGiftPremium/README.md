[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputStorePaymentGiftPremium

# inputStorePaymentGiftPremium

Info about a gifted Telegram Premium purchase

```tl
inputStorePaymentGiftPremium#616f7fe8 user_id:InputUser currency:string amount:long = InputStorePaymentPurpose;
```

* ID : `#616f7fe8`
* Schema : API , Layer 233
* Added : [Layer 144](../../layer/144/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputStorePaymentGiftPremium/](https://tl.liveproto.dev/constructor/inputStorePaymentGiftPremium/)
* Telegram docs : [core.telegram.org/constructor/inputStorePaymentGiftPremium](https://core.telegram.org/constructor/inputStorePaymentGiftPremium)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user to which the Telegram Premium subscription was gifted |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code |
| `amount` | `long` | Required | Price of the product in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |

## Type

[`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md)

Other constructors of this type : [`inputStorePaymentPremiumSubscription`](../../constructor/inputStorePaymentPremiumSubscription/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md) , [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md) , [`inputStorePaymentStarsGift`](../../constructor/inputStorePaymentStarsGift/README.md) , [`inputStorePaymentStarsGiveaway`](../../constructor/inputStorePaymentStarsGiveaway/README.md) , [`inputStorePaymentAuthCode`](../../constructor/inputStorePaymentAuthCode/README.md)

## Related

[`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md) , [`inputStorePaymentPremiumSubscription`](../../constructor/inputStorePaymentPremiumSubscription/README.md) , [`inputStorePaymentStarsGift`](../../constructor/inputStorePaymentStarsGift/README.md) , [`inputInvoicePremiumGiftCode`](../../constructor/inputInvoicePremiumGiftCode/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputStickerSetPremiumGifts`](../../constructor/inputStickerSetPremiumGifts/README.md) , [`inputStorePaymentAuthCode`](../../constructor/inputStorePaymentAuthCode/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Added
