[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / paymentReceiptStars

# payments.paymentReceiptStars

Receipt for payment made using Telegram Stars

```tl
payments.paymentReceiptStars#dabbf83a flags:# date:int bot_id:long title:string description:string photo:flags.2?WebDocument invoice:Invoice currency:string total_amount:long transaction_id:string users:Vector<User> = payments.PaymentReceipt;
```

* ID : `#dabbf83a`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.paymentReceiptStars/](https://tl.liveproto.dev/constructor/payments.paymentReceiptStars/)
* Telegram docs : [core.telegram.org/constructor/payments.paymentReceiptStars](https://core.telegram.org/constructor/payments.paymentReceiptStars)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `date` | `int` | Required | Date of generation |
| `bot_id` | `long` | Required | Bot ID |
| `title` | `string` | Required | Title |
| `description` | `string` | Required | Description |
| `photo` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.2` | Product photo |
| `invoice` | [`Invoice`](../../type/Invoice/README.md) | Required | Invoice |
| `currency` | `string` | Required | Currency, always XTR |
| `total_amount` | `long` | Required | Amount of Telegram Stars |
| `transaction_id` | `string` | Required | Transaction ID |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Info about users mentioned in the other fields |

## Type

[`payments.PaymentReceipt`](../../type/payments.PaymentReceipt/README.md)

Other constructors of this type : [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md)

## Related

[`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md) , [`payments.paymentVerificationNeeded`](../../constructor/payments.paymentVerificationNeeded/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Added
