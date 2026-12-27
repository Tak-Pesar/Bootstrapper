[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / PaymentReceipt

# payments.PaymentReceipt

Payment receipt

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.PaymentReceipt/](https://tl.liveproto.dev/type/payments.PaymentReceipt/)
* Telegram docs : [core.telegram.org/type/payments.PaymentReceipt](https://core.telegram.org/type/payments.PaymentReceipt)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) | `#70c4fe03` | Receipt |
| [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) | `#dabbf83a` | Receipt for payment made using Telegram Stars |

## Signature

```tl
payments.paymentReceipt#70c4fe03 flags:# date:int bot_id:long provider_id:long title:string description:string photo:flags.2?WebDocument invoice:Invoice info:flags.0?PaymentRequestedInfo shipping:flags.1?ShippingOption tip_amount:flags.3?long currency:string total_amount:long credentials_title:string users:Vector<User> = payments.PaymentReceipt;
payments.paymentReceiptStars#dabbf83a flags:# date:int bot_id:long title:string description:string photo:flags.2?WebDocument invoice:Invoice currency:string total_amount:long transaction_id:string users:Vector<User> = payments.PaymentReceipt;
```

## Used by

### Returned by 1

[`payments.getPaymentReceipt`](../../method/payments.getPaymentReceipt/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
