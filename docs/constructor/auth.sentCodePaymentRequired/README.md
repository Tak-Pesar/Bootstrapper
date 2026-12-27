[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / sentCodePaymentRequired

# auth.sentCodePaymentRequired

Official apps may receive this constructor, indicating that due to the high cost of SMS verification codes for the user's country/provider, the user must purchase a Telegram Premium subscription in order to proceed with the login/signup, see here for more info

```tl
auth.sentCodePaymentRequired#f8827ebf store_product:string phone_code_hash:string support_email_address:string support_email_subject:string premium_days:int currency:string amount:long = auth.SentCode;
```

* ID : `#f8827ebf`
* Schema : API , Layer 233
* Added : [Layer 201](../../layer/201/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.sentCodePaymentRequired/](https://tl.liveproto.dev/constructor/auth.sentCodePaymentRequired/)
* Telegram docs : [core.telegram.org/constructor/auth.sentCodePaymentRequired](https://core.telegram.org/constructor/auth.sentCodePaymentRequired)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `store_product` | `string` | Required | For official apps, tore identifier of the Telegram Premium subscription |
| `phone_code_hash` | `string` | Required | Phone code hash, to be stored and later re-used with [auth.signIn](../../method/auth.signIn/README.md) |
| `support_email_address` | `string` | Required | An email address that can be contacted for more information about this request |
| `support_email_subject` | `string` | Required | The mandatory subject for the email |
| `premium_days` | `int` | Required | Duration in days of the Telegram Premium subscription granted by this purchase |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code |
| `amount` | `long` | Required | Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |

## Type

[`auth.SentCode`](../../type/auth.SentCode/README.md)

Other constructors of this type : [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md)

## Related

[`auth.sentCodeTypeSetUpEmailRequired`](../../constructor/auth.sentCodeTypeSetUpEmailRequired/README.md) , [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Changed
* [Layer 215](../../layer/215/README.md) : Changed
* [Layer 214](../../layer/214/README.md) : Changed
* [Layer 201](../../layer/201/README.md) : Added
