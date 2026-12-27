[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputStorePaymentStarsGift

# inputStorePaymentStarsGift

Used to gift Telegram Stars to a friend

```tl
inputStorePaymentStarsGift#1d741ef7 user_id:InputUser stars:long currency:string amount:long = InputStorePaymentPurpose;
```

* ID : `#1d741ef7`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputStorePaymentStarsGift/](https://tl.liveproto.dev/constructor/inputStorePaymentStarsGift/)
* Telegram docs : [core.telegram.org/constructor/inputStorePaymentStarsGift](https://core.telegram.org/constructor/inputStorePaymentStarsGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user to which the stars should be gifted |
| `stars` | `long` | Required | Amount of stars to gift |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code |
| `amount` | `long` | Required | Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |

## Type

[`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md)

Other constructors of this type : [`inputStorePaymentPremiumSubscription`](../../constructor/inputStorePaymentPremiumSubscription/README.md) , [`inputStorePaymentGiftPremium`](../../constructor/inputStorePaymentGiftPremium/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md) , [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md) , [`inputStorePaymentStarsGiveaway`](../../constructor/inputStorePaymentStarsGiveaway/README.md) , [`inputStorePaymentAuthCode`](../../constructor/inputStorePaymentAuthCode/README.md)

## Related

[`inputStorePaymentGiftPremium`](../../constructor/inputStorePaymentGiftPremium/README.md) , [`inputStorePaymentStarsGiveaway`](../../constructor/inputStorePaymentStarsGiveaway/README.md) , [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
