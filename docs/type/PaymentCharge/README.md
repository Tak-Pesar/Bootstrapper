[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PaymentCharge

# PaymentCharge

Charged payment

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PaymentCharge/](https://tl.liveproto.dev/type/PaymentCharge/)
* Telegram docs : [core.telegram.org/type/PaymentCharge](https://core.telegram.org/type/PaymentCharge)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`paymentCharge`](../../constructor/paymentCharge/README.md) | `#ea02c27e` | Payment identifier |

## Signature

```tl
paymentCharge#ea02c27e id:string provider_charge_id:string = PaymentCharge;
```

## Used by

### Contained in 2

[`messageActionPaymentRefunded`](../../constructor/messageActionPaymentRefunded/README.md) , [`messageActionPaymentSentMe`](../../constructor/messageActionPaymentSentMe/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
