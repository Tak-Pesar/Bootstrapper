[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputStorePaymentAuthCode

# inputStorePaymentAuthCode

Indicates payment for a login code

```tl
inputStorePaymentAuthCode#3fc18057 flags:# restore:flags.0?true phone_number:string phone_code_hash:string premium_days:int currency:string amount:long = InputStorePaymentPurpose;
```

* ID : `#3fc18057`
* Schema : API , Layer 233
* Added : [Layer 201](../../layer/201/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputStorePaymentAuthCode/](https://tl.liveproto.dev/constructor/inputStorePaymentAuthCode/)
* Telegram docs : [core.telegram.org/constructor/inputStorePaymentAuthCode](https://core.telegram.org/constructor/inputStorePaymentAuthCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `restore` | `true` | Flag `flags.0` | Set this flag to restore a previously made purchase |
| `phone_number` | `string` | Required | Phone number |
| `phone_code_hash` | `string` | Required | phone\_code\_hash returned by [auth.sendCode](../../method/auth.sendCode/README.md) |
| `premium_days` | `int` | Required | Duration in days of the Telegram Premium subscription granted by this purchase, as indicated in [auth.sentCodePaymentRequired](../../constructor/auth.sentCodePaymentRequired/README.md).premium\_days |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code |
| `amount` | `long` | Required | Price of the product in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |

## Type

[`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md)

Other constructors of this type : [`inputStorePaymentPremiumSubscription`](../../constructor/inputStorePaymentPremiumSubscription/README.md) , [`inputStorePaymentGiftPremium`](../../constructor/inputStorePaymentGiftPremium/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md) , [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md) , [`inputStorePaymentStarsGift`](../../constructor/inputStorePaymentStarsGift/README.md) , [`inputStorePaymentStarsGiveaway`](../../constructor/inputStorePaymentStarsGiveaway/README.md)

## Related

[`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputInvoicePremiumAuthCode`](../../constructor/inputInvoicePremiumAuthCode/README.md) , [`inputStorePaymentGiftPremium`](../../constructor/inputStorePaymentGiftPremium/README.md) , [`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md) , [`inputStorePaymentPremiumSubscription`](../../constructor/inputStorePaymentPremiumSubscription/README.md) , [`inputStorePaymentStarsGift`](../../constructor/inputStorePaymentStarsGift/README.md) , [`inputStorePaymentStarsGiveaway`](../../constructor/inputStorePaymentStarsGiveaway/README.md) , [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Changed
* [Layer 201](../../layer/201/README.md) : Added
