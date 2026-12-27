[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / recoverPassword

# auth.recoverPassword

Reset the 2FA password using the recovery code sent using [auth.requestPasswordRecovery](../../method/auth.requestPasswordRecovery/README.md)

```tl
auth.recoverPassword#37096c70 flags:# code:string new_settings:flags.0?account.PasswordInputSettings = auth.Authorization;
```

* ID : `#37096c70`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.recoverPassword/](https://tl.liveproto.dev/method/auth.recoverPassword/)
* Telegram docs : [core.telegram.org/method/auth.recoverPassword](https://core.telegram.org/method/auth.recoverPassword)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `code` | `string` | Required | Code received via email |
| `new_settings` | [`account.PasswordInputSettings`](../../type/account.PasswordInputSettings/README.md) | Optional `flags.0` | New password |

## Result

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Constructors that can be returned : [`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CODE_EMPTY` | The provided code is empty |
| 400 | `NEW_SETTINGS_INVALID` | The new password settings are invalid |

## Related

[`auth.checkPassword`](../../method/auth.checkPassword/README.md) , [`auth.checkRecoveryPassword`](../../method/auth.checkRecoveryPassword/README.md) , [`auth.requestPasswordRecovery`](../../method/auth.requestPasswordRecovery/README.md)

## Layer history

* [Layer 131](../../layer/131/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Added
