[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / paymentFormStarGift

# payments.paymentFormStarGift

Represents a payment form for a gift, see here for more info

```tl
payments.paymentFormStarGift#b425cfe1 form_id:long invoice:Invoice = payments.PaymentForm;
```

* ID : `#b425cfe1`
* Schema : API , Layer 233
* Added : [Layer 189](../../layer/189/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.paymentFormStarGift/](https://tl.liveproto.dev/constructor/payments.paymentFormStarGift/)
* Telegram docs : [core.telegram.org/constructor/payments.paymentFormStarGift](https://core.telegram.org/constructor/payments.paymentFormStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `form_id` | `long` | Required | Form ID |
| `invoice` | [`Invoice`](../../type/Invoice/README.md) | Required | Invoice |

## Type

[`payments.PaymentForm`](../../type/payments.PaymentForm/README.md)

Other constructors of this type : [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md)

## Related

[`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md)

## Layer history

* [Layer 189](../../layer/189/README.md) : Added
