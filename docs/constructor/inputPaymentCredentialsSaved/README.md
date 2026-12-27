[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPaymentCredentialsSaved

# inputPaymentCredentialsSaved

Saved payment credentials

```tl
inputPaymentCredentialsSaved#c10eb2cf id:string tmp_password:bytes = InputPaymentCredentials;
```

* ID : `#c10eb2cf`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPaymentCredentialsSaved/](https://tl.liveproto.dev/constructor/inputPaymentCredentialsSaved/)
* Telegram docs : [core.telegram.org/constructor/inputPaymentCredentialsSaved](https://core.telegram.org/constructor/inputPaymentCredentialsSaved)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `string` | Required | Credential ID |
| `tmp_password` | `bytes` | Required | Temporary password |

## Type

[`InputPaymentCredentials`](../../type/InputPaymentCredentials/README.md)

Other constructors of this type : [`inputPaymentCredentials`](../../constructor/inputPaymentCredentials/README.md) , [`inputPaymentCredentialsApplePay`](../../constructor/inputPaymentCredentialsApplePay/README.md) , [`inputPaymentCredentialsGooglePay`](../../constructor/inputPaymentCredentialsGooglePay/README.md)

## Related

[`inputPaymentCredentials`](../../constructor/inputPaymentCredentials/README.md) , [`paymentSavedCredentialsCard`](../../constructor/paymentSavedCredentialsCard/README.md) , [`inputPaymentCredentialsApplePay`](../../constructor/inputPaymentCredentialsApplePay/README.md) , [`inputPaymentCredentialsGooglePay`](../../constructor/inputPaymentCredentialsGooglePay/README.md) , [`inputPasskeyCredentialPublicKey`](../../constructor/inputPasskeyCredentialPublicKey/README.md) , [`inputPrivacyKeySavedMusic`](../../constructor/inputPrivacyKeySavedMusic/README.md) , [`inputSavedStarGiftChat`](../../constructor/inputSavedStarGiftChat/README.md) , [`inputSavedStarGiftSlug`](../../constructor/inputSavedStarGiftSlug/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
