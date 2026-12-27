[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPasskeyResponseRegister

# inputPasskeyResponseRegister

WebAuthn registration response used when registering a new passkey, see here for more info on the full flow

```tl
inputPasskeyResponseRegister#3e63935c client_data:DataJSON attestation_data:bytes = InputPasskeyResponse;
```

* ID : `#3e63935c`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPasskeyResponseRegister/](https://tl.liveproto.dev/constructor/inputPasskeyResponseRegister/)
* Telegram docs : [core.telegram.org/constructor/inputPasskeyResponseRegister](https://core.telegram.org/constructor/inputPasskeyResponseRegister)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `client_data` | [`DataJSON`](../../type/DataJSON/README.md) | Required | Base64url-decoded clientDataJSON field of an AuthenticatorAttestationResponse, wrapped in [dataJSON](../../constructor/dataJSON/README.md) |
| `attestation_data` | `bytes` | Required | Base64url-decoded attestationObject field of an AuthenticatorAttestationResponse |

## Type

[`InputPasskeyResponse`](../../type/InputPasskeyResponse/README.md)

Other constructors of this type : [`inputPasskeyResponseLogin`](../../constructor/inputPasskeyResponseLogin/README.md)

## Related

[`inputPasskeyResponseLogin`](../../constructor/inputPasskeyResponseLogin/README.md) , [`inputPasskeyCredentialPublicKey`](../../constructor/inputPasskeyCredentialPublicKey/README.md) , [`passkey`](../../constructor/passkey/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`inputFile`](../../constructor/inputFile/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md) , [`inputTheme`](../../constructor/inputTheme/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
