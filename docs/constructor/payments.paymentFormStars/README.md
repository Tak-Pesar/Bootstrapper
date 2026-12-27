[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / paymentFormStars

# payments.paymentFormStars

Represents a payment form, for payments to be using Telegram Stars, see here for more info

```tl
payments.paymentFormStars#7bf6b15c flags:# form_id:long bot_id:long title:string description:string photo:flags.5?WebDocument invoice:Invoice users:Vector<User> = payments.PaymentForm;
```

* ID : `#7bf6b15c`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.paymentFormStars/](https://tl.liveproto.dev/constructor/payments.paymentFormStars/)
* Telegram docs : [core.telegram.org/constructor/payments.paymentFormStars](https://core.telegram.org/constructor/payments.paymentFormStars)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `form_id` | `long` | Required | Form ID |
| `bot_id` | `long` | Required | Bot ID |
| `title` | `string` | Required | Form title |
| `description` | `string` | Required | Description |
| `photo` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.5` | Product photo |
| `invoice` | [`Invoice`](../../type/Invoice/README.md) | Required | Invoice |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Info about users mentioned in the other fields |

## Type

[`payments.PaymentForm`](../../type/payments.PaymentForm/README.md)

Other constructors of this type : [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md)

## Related

[`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) , [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md) , [`payments.paymentVerificationNeeded`](../../constructor/payments.paymentVerificationNeeded/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Added
