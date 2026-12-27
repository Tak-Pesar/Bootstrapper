[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / paymentVerificationNeeded

# payments.paymentVerificationNeeded

Payment was not successful, additional verification is needed

```tl
payments.paymentVerificationNeeded#d8411139 url:string = payments.PaymentResult;
```

* ID : `#d8411139`
* Schema : API , Layer 233
* Added : [Layer 104](../../layer/104/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.paymentVerificationNeeded/](https://tl.liveproto.dev/constructor/payments.paymentVerificationNeeded/)
* Telegram docs : [core.telegram.org/constructor/payments.paymentVerificationNeeded](https://core.telegram.org/constructor/payments.paymentVerificationNeeded)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | URL for additional payment credentials verification |

## Type

[`payments.PaymentResult`](../../type/payments.PaymentResult/README.md)

Other constructors of this type : [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md)

## Related

[`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md)

## Layer history

* [Layer 104](../../layer/104/README.md) : Added
