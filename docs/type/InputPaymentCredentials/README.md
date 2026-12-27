[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputPaymentCredentials

# InputPaymentCredentials

Payment credentials

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputPaymentCredentials/](https://tl.liveproto.dev/type/InputPaymentCredentials/)
* Telegram docs : [core.telegram.org/type/InputPaymentCredentials](https://core.telegram.org/type/InputPaymentCredentials)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputPaymentCredentialsSaved`](../../constructor/inputPaymentCredentialsSaved/README.md) | `#c10eb2cf` | Saved payment credentials |
| [`inputPaymentCredentials`](../../constructor/inputPaymentCredentials/README.md) | `#3417d728` | Payment credentials |
| [`inputPaymentCredentialsApplePay`](../../constructor/inputPaymentCredentialsApplePay/README.md) | `#0aa1c39f` | Apple pay payment credentials |
| [`inputPaymentCredentialsGooglePay`](../../constructor/inputPaymentCredentialsGooglePay/README.md) | `#8ac32801` | Google Pay payment credentials |

## Signature

```tl
inputPaymentCredentialsSaved#c10eb2cf id:string tmp_password:bytes = InputPaymentCredentials;
inputPaymentCredentials#3417d728 flags:# save:flags.0?true data:DataJSON = InputPaymentCredentials;
inputPaymentCredentialsApplePay#aa1c39f payment_data:DataJSON = InputPaymentCredentials;
inputPaymentCredentialsGooglePay#8ac32801 payment_token:DataJSON = InputPaymentCredentials;
```

## Used by

### Accepted by 1

[`payments.sendPaymentForm`](../../method/payments.sendPaymentForm/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
