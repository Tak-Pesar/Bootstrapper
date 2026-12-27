[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / premiumGiftCodeOption

# premiumGiftCodeOption

Contains info about a giveaway/gift option

```tl
premiumGiftCodeOption#257e962b flags:# users:int months:int store_product:flags.0?string store_quantity:flags.1?int currency:string amount:long = PremiumGiftCodeOption;
```

* ID : `#257e962b`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/premiumGiftCodeOption/](https://tl.liveproto.dev/constructor/premiumGiftCodeOption/)
* Telegram docs : [core.telegram.org/constructor/premiumGiftCodeOption](https://core.telegram.org/constructor/premiumGiftCodeOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `users` | `int` | Required | Number of users which will be able to activate the gift codes |
| `months` | `int` | Required | Duration in months of each gifted Telegram Premium subscription |
| `store_product` | `string` | Optional `flags.0` | Identifier of the store product associated with the option, official apps only |
| `store_quantity` | `int` | Optional `flags.1` | Number of times the store product must be paid |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code |
| `amount` | `long` | Required | Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |

## Type

[`PremiumGiftCodeOption`](../../type/PremiumGiftCodeOption/README.md)

## Related

[`inputInvoicePremiumGiftCode`](../../constructor/inputInvoicePremiumGiftCode/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`premiumSubscriptionOption`](../../constructor/premiumSubscriptionOption/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md) , [`messageActionGiftCode`](../../constructor/messageActionGiftCode/README.md) , [`messageActionGiftPremium`](../../constructor/messageActionGiftPremium/README.md) , [`inputInvoicePremiumAuthCode`](../../constructor/inputInvoicePremiumAuthCode/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
