[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPaymentCredentials

# inputPaymentCredentials

Payment credentials

```tl
inputPaymentCredentials#3417d728 flags:# save:flags.0?true data:DataJSON = InputPaymentCredentials;
```

* ID : `#3417d728`
* Schema : API , Layer 233
* Added : [Layer 64](../../layer/64/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPaymentCredentials/](https://tl.liveproto.dev/constructor/inputPaymentCredentials/)
* Telegram docs : [core.telegram.org/constructor/inputPaymentCredentials](https://core.telegram.org/constructor/inputPaymentCredentials)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `save` | `true` | Flag `flags.0` | Save payment credential for future use |
| `data` | [`DataJSON`](../../type/DataJSON/README.md) | Required | Payment credentials |

## Type

[`InputPaymentCredentials`](../../type/InputPaymentCredentials/README.md)

Other constructors of this type : [`inputPaymentCredentialsSaved`](../../constructor/inputPaymentCredentialsSaved/README.md) , [`inputPaymentCredentialsApplePay`](../../constructor/inputPaymentCredentialsApplePay/README.md) , [`inputPaymentCredentialsGooglePay`](../../constructor/inputPaymentCredentialsGooglePay/README.md)

## Related

[`inputPaymentCredentialsSaved`](../../constructor/inputPaymentCredentialsSaved/README.md) , [`inputPaymentCredentialsApplePay`](../../constructor/inputPaymentCredentialsApplePay/README.md) , [`inputPaymentCredentialsGooglePay`](../../constructor/inputPaymentCredentialsGooglePay/README.md) , [`paymentSavedCredentialsCard`](../../constructor/paymentSavedCredentialsCard/README.md) , [`inputPasskeyCredentialPublicKey`](../../constructor/inputPasskeyCredentialPublicKey/README.md) , [`inputStorePaymentAuthCode`](../../constructor/inputStorePaymentAuthCode/README.md) , [`inputStorePaymentGiftPremium`](../../constructor/inputStorePaymentGiftPremium/README.md) , [`inputStorePaymentPremiumGiveaway`](../../constructor/inputStorePaymentPremiumGiveaway/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
