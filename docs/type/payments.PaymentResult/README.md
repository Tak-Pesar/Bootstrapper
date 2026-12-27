[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / PaymentResult

# payments.PaymentResult

Payment result

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.PaymentResult/](https://tl.liveproto.dev/type/payments.PaymentResult/)
* Telegram docs : [core.telegram.org/type/payments.PaymentResult](https://core.telegram.org/type/payments.PaymentResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) | `#4e5f810d` | Payment result |
| [`payments.paymentVerificationNeeded`](../../constructor/payments.paymentVerificationNeeded/README.md) | `#d8411139` | Payment was not successful, additional verification is needed |

## Signature

```tl
payments.paymentResult#4e5f810d updates:Updates = payments.PaymentResult;
payments.paymentVerificationNeeded#d8411139 url:string = payments.PaymentResult;
```

## Used by

### Returned by 2

[`payments.sendPaymentForm`](../../method/payments.sendPaymentForm/README.md) , [`payments.sendStarsForm`](../../method/payments.sendStarsForm/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
