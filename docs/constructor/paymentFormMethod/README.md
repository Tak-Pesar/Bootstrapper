[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / paymentFormMethod

# paymentFormMethod

Represents an additional payment method

```tl
paymentFormMethod#88f8f21b url:string title:string = PaymentFormMethod;
```

* ID : `#88f8f21b`
* Schema : API , Layer 233
* Added : [Layer 144](../../layer/144/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/paymentFormMethod/](https://tl.liveproto.dev/constructor/paymentFormMethod/)
* Telegram docs : [core.telegram.org/constructor/paymentFormMethod](https://core.telegram.org/constructor/paymentFormMethod)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | URL to open in a webview to process the payment |
| `title` | `string` | Required | Payment method description |

## Type

[`PaymentFormMethod`](../../type/PaymentFormMethod/README.md)

## Related

[`paymentCharge`](../../constructor/paymentCharge/README.md) , [`inputPaymentCredentials`](../../constructor/inputPaymentCredentials/README.md) , [`onrampMethodAvailability`](../../constructor/onrampMethodAvailability/README.md) , [`paymentRequestedInfo`](../../constructor/paymentRequestedInfo/README.md) , [`inputPaymentCredentialsSaved`](../../constructor/inputPaymentCredentialsSaved/README.md) , [`messageActionPaymentRefunded`](../../constructor/messageActionPaymentRefunded/README.md) , [`messageActionPaymentSent`](../../constructor/messageActionPaymentSent/README.md) , [`paymentSavedCredentialsCard`](../../constructor/paymentSavedCredentialsCard/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Added
