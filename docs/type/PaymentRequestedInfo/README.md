[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PaymentRequestedInfo

# PaymentRequestedInfo

Requested payment info

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PaymentRequestedInfo/](https://tl.liveproto.dev/type/PaymentRequestedInfo/)
* Telegram docs : [core.telegram.org/type/PaymentRequestedInfo](https://core.telegram.org/type/PaymentRequestedInfo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`paymentRequestedInfo`](../../constructor/paymentRequestedInfo/README.md) | `#909c3f94` | Order info provided by the user |

## Signature

```tl
paymentRequestedInfo#909c3f94 flags:# name:flags.0?string phone:flags.1?string email:flags.2?string shipping_address:flags.3?PostAddress = PaymentRequestedInfo;
```

## Used by

### Accepted by 1

[`payments.validateRequestedInfo`](../../method/payments.validateRequestedInfo/README.md)

### Contained in 5

[`messageActionPaymentSentMe`](../../constructor/messageActionPaymentSentMe/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`payments.savedInfo`](../../constructor/payments.savedInfo/README.md) , [`updateBotPrecheckoutQuery`](../../constructor/updateBotPrecheckoutQuery/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
