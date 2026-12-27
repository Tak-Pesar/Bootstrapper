[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPasskeyResponseLogin

# inputPasskeyResponseLogin

WebAuthn authentication response used when logging in with a passkey, see here for more info on the full flow

```tl
inputPasskeyResponseLogin#c31fc14a client_data:DataJSON authenticator_data:bytes signature:bytes user_handle:string = InputPasskeyResponse;
```

* ID : `#c31fc14a`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPasskeyResponseLogin/](https://tl.liveproto.dev/constructor/inputPasskeyResponseLogin/)
* Telegram docs : [core.telegram.org/constructor/inputPasskeyResponseLogin](https://core.telegram.org/constructor/inputPasskeyResponseLogin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `client_data` | [`DataJSON`](../../type/DataJSON/README.md) | Required | Base64url-decoded clientDataJSON field of an AuthenticatorAssertionResponse, wrapped in [dataJSON](../../constructor/dataJSON/README.md) |
| `authenticator_data` | `bytes` | Required | Base64url-decoded authenticatorData field of an AuthenticatorAssertionResponse |
| `signature` | `bytes` | Required | Base64url-decoded signature field of an AuthenticatorAssertionResponse |
| `user_handle` | `string` | Required | Base64url-decoded userHandle field of an AuthenticatorAssertionResponse. The user handle specified by the server is in \<dc\_id\>:\<user\_id\> format |

## Type

[`InputPasskeyResponse`](../../type/InputPasskeyResponse/README.md)

Other constructors of this type : [`inputPasskeyResponseRegister`](../../constructor/inputPasskeyResponseRegister/README.md)

## Related

[`inputPasskeyResponseRegister`](../../constructor/inputPasskeyResponseRegister/README.md) , [`inputPasskeyCredentialPublicKey`](../../constructor/inputPasskeyCredentialPublicKey/README.md) , [`passkey`](../../constructor/passkey/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`inputFile`](../../constructor/inputFile/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md) , [`inputTheme`](../../constructor/inputTheme/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
