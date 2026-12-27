[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPasskeyCredentialPublicKey

# inputPasskeyCredentialPublicKey

Public-key passkey credential used both for registration and for login, see creating a passkey and logging in with a passkey for the full flows

```tl
inputPasskeyCredentialPublicKey#3c27b78f id:string raw_id:string response:InputPasskeyResponse = InputPasskeyCredential;
```

* ID : `#3c27b78f`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPasskeyCredentialPublicKey/](https://tl.liveproto.dev/constructor/inputPasskeyCredentialPublicKey/)
* Telegram docs : [core.telegram.org/constructor/inputPasskeyCredentialPublicKey](https://core.telegram.org/constructor/inputPasskeyCredentialPublicKey)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `string` | Required | id field of a PublicKeyCredential, passed as-is without base64url-decoding when using the JSON representation |
| `raw_id` | `string` | Required | rawId field of a PublicKeyCredential, passed as-is without base64url-decoding when using the JSON representation |
| `response` | [`InputPasskeyResponse`](../../type/InputPasskeyResponse/README.md) | Required | Registration or login response |

## Type

[`InputPasskeyCredential`](../../type/InputPasskeyCredential/README.md)

## Related

[`cdnPublicKey`](../../constructor/cdnPublicKey/README.md) , [`inputPaymentCredentials`](../../constructor/inputPaymentCredentials/README.md) , [`inputPasskeyResponseLogin`](../../constructor/inputPasskeyResponseLogin/README.md) , [`inputPasskeyResponseRegister`](../../constructor/inputPasskeyResponseRegister/README.md) , [`inputPaymentCredentialsSaved`](../../constructor/inputPaymentCredentialsSaved/README.md) , [`inputPrivacyKeyAbout`](../../constructor/inputPrivacyKeyAbout/README.md) , [`inputPrivacyKeyBirthday`](../../constructor/inputPrivacyKeyBirthday/README.md) , [`inputPrivacyKeyForwards`](../../constructor/inputPrivacyKeyForwards/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
