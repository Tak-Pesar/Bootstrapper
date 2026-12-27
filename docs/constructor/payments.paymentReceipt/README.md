[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / paymentReceipt

# payments.paymentReceipt

Receipt

```tl
payments.paymentReceipt#70c4fe03 flags:# date:int bot_id:long provider_id:long title:string description:string photo:flags.2?WebDocument invoice:Invoice info:flags.0?PaymentRequestedInfo shipping:flags.1?ShippingOption tip_amount:flags.3?long currency:string total_amount:long credentials_title:string users:Vector<User> = payments.PaymentReceipt;
```

* ID : `#70c4fe03`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.paymentReceipt/](https://tl.liveproto.dev/constructor/payments.paymentReceipt/)
* Telegram docs : [core.telegram.org/constructor/payments.paymentReceipt](https://core.telegram.org/constructor/payments.paymentReceipt)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `date` | `int` | Required | Date of generation |
| `bot_id` | `long` | Required | Bot ID |
| `provider_id` | `long` | Required | Provider ID |
| `title` | `string` | Required | Title |
| `description` | `string` | Required | Description |
| `photo` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.2` | Photo |
| `invoice` | [`Invoice`](../../type/Invoice/README.md) | Required | Invoice |
| `info` | [`PaymentRequestedInfo`](../../type/PaymentRequestedInfo/README.md) | Optional `flags.0` | Info |
| `shipping` | [`ShippingOption`](../../type/ShippingOption/README.md) | Optional `flags.1` | Selected shipping option |
| `tip_amount` | `long` | Optional `flags.3` | Tipped amount |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code |
| `total_amount` | `long` | Required | Total amount in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |
| `credentials_title` | `string` | Required | Payment credential name |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users |

## Type

[`payments.PaymentReceipt`](../../type/payments.PaymentReceipt/README.md)

Other constructors of this type : [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md)

## Related

[`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentVerificationNeeded`](../../constructor/payments.paymentVerificationNeeded/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
