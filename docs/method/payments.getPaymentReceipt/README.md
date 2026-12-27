[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getPaymentReceipt

# payments.getPaymentReceipt

Get payment receipt

```tl
payments.getPaymentReceipt#2478d1cc peer:InputPeer msg_id:int = payments.PaymentReceipt;
```

* ID : `#2478d1cc`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getPaymentReceipt/](https://tl.liveproto.dev/method/payments.getPaymentReceipt/)
* Telegram docs : [core.telegram.org/method/payments.getPaymentReceipt](https://core.telegram.org/method/payments.getPaymentReceipt)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer where the payment receipt was sent |
| `msg_id` | `int` | Required | Message ID of receipt |

## Result

[`payments.PaymentReceipt`](../../type/payments.PaymentReceipt/README.md)

Constructors that can be returned : [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |

## Related

[`payments.getPaymentForm`](../../method/payments.getPaymentForm/README.md) , [`payments.sendPaymentForm`](../../method/payments.sendPaymentForm/README.md)

## Layer history

* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
