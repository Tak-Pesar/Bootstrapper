[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / finishPasskeyLogin

# auth.finishPasskeyLogin

Complete login with a passkey over an unauthenticated connection, see here for more info

```tl
auth.finishPasskeyLogin#9857ad07 flags:# credential:InputPasskeyCredential from_dc_id:flags.0?int from_auth_key_id:flags.0?long = auth.Authorization;
```

* ID : `#9857ad07`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.finishPasskeyLogin/](https://tl.liveproto.dev/method/auth.finishPasskeyLogin/)
* Telegram docs : [core.telegram.org/method/auth.finishPasskeyLogin](https://core.telegram.org/method/auth.finishPasskeyLogin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `credential` | [`InputPasskeyCredential`](../../type/InputPasskeyCredential/README.md) | Required | Passkey assertion result |
| `from_dc_id` | `int` | Optional `flags.0` | DC ID used for the initial [auth.initPasskeyLogin](../../method/auth.initPasskeyLogin/README.md) request; set only if the user's DC is different from the DC used for the initial [auth.initPasskeyLogin](../../method/auth.initPasskeyLogin/README.md) |
| `from_auth_key_id` | `long` | Optional `flags.0` | Auth key ID for the connection to from\_dc\_id (use the permanent auth key ID if PFS is enabled); set only if the user's DC is different from the DC used for the initial [auth.initPasskeyLogin](../../method/auth.initPasskeyLogin/README.md) |

## Result

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Constructors that can be returned : [`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 500 | `AUTH_RESTART` | Restart the authorization process |
| 400 | `CREDENTIAL_INVALID` | The specified credential is invalid |
| 400 | `PASSKEY_ORIGIN_MISMATCH` | Third-party clients currently don't support passkeys even when changing the origin |

## Related

[`auth.initPasskeyLogin`](../../method/auth.initPasskeyLogin/README.md) , [`auth.finishFirebasePnvLogin`](../../method/auth.finishFirebasePnvLogin/README.md) , [`auth.acceptLoginToken`](../../method/auth.acceptLoginToken/README.md) , [`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md) , [`auth.importLoginToken`](../../method/auth.importLoginToken/README.md) , [`auth.resetLoginEmail`](../../method/auth.resetLoginEmail/README.md) , [`auth.initFirebasePnvLogin`](../../method/auth.initFirebasePnvLogin/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
