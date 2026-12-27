[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / paymentCharge

# paymentCharge

Payment identifier

```tl
paymentCharge#ea02c27e id:string provider_charge_id:string = PaymentCharge;
```

* ID : `#ea02c27e`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/paymentCharge/](https://tl.liveproto.dev/constructor/paymentCharge/)
* Telegram docs : [core.telegram.org/constructor/paymentCharge](https://core.telegram.org/constructor/paymentCharge)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `string` | Required | Telegram payment identifier |
| `provider_charge_id` | `string` | Required | Provider payment identifier |

## Type

[`PaymentCharge`](../../type/PaymentCharge/README.md)

## Related

[`inputPaymentCredentials`](../../constructor/inputPaymentCredentials/README.md) , [`paymentFormMethod`](../../constructor/paymentFormMethod/README.md) , [`paymentRequestedInfo`](../../constructor/paymentRequestedInfo/README.md) , [`inputPaymentCredentialsSaved`](../../constructor/inputPaymentCredentialsSaved/README.md) , [`messageActionPaymentRefunded`](../../constructor/messageActionPaymentRefunded/README.md) , [`messageActionPaymentSent`](../../constructor/messageActionPaymentSent/README.md) , [`paymentSavedCredentialsCard`](../../constructor/paymentSavedCredentialsCard/README.md) , [`inputPaymentCredentialsApplePay`](../../constructor/inputPaymentCredentialsApplePay/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
