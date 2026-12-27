[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / acceptAuthorization

# account.acceptAuthorization

Sends a Telegram Passport authorization form, effectively sharing data with the service

```tl
account.acceptAuthorization#f3ed4c73 bot_id:long scope:string public_key:string value_hashes:Vector<SecureValueHash> credentials:SecureCredentialsEncrypted = Bool;
```

* ID : `#f3ed4c73`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.acceptAuthorization/](https://tl.liveproto.dev/method/account.acceptAuthorization/)
* Telegram docs : [core.telegram.org/method/account.acceptAuthorization](https://core.telegram.org/method/account.acceptAuthorization)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot_id` | `long` | Required | Bot ID |
| `scope` | `string` | Required | Telegram Passport element types requested by the service |
| `public_key` | `string` | Required | Service's public key |
| `value_hashes` | `Vector<`[`SecureValueHash`](../../type/SecureValueHash/README.md)`>` | Required | Types of values sent and their hashes |
| `credentials` | [`SecureCredentialsEncrypted`](../../type/SecureCredentialsEncrypted/README.md) | Required | Encrypted values |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `PUBLIC_KEY_REQUIRED` | A public key is required |

## Related

[`account.getAuthorizations`](../../method/account.getAuthorizations/README.md) , [`account.resetAuthorization`](../../method/account.resetAuthorization/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getAuthorizationForm`](../../method/account.getAuthorizationForm/README.md) , [`account.getWebAuthorizations`](../../method/account.getWebAuthorizations/README.md) , [`account.resetWebAuthorization`](../../method/account.resetWebAuthorization/README.md) , [`account.resetWebAuthorizations`](../../method/account.resetWebAuthorizations/README.md) , [`account.setAuthorizationTTL`](../../method/account.setAuthorizationTTL/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Added
