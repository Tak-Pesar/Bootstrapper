[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / checkPassword

# auth.checkPassword

Try logging to an account protected by a 2FA password

```tl
auth.checkPassword#d18b4d16 password:InputCheckPasswordSRP = auth.Authorization;
```

* ID : `#d18b4d16`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.checkPassword/](https://tl.liveproto.dev/method/auth.checkPassword/)
* Telegram docs : [core.telegram.org/method/auth.checkPassword](https://core.telegram.org/method/auth.checkPassword)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `password` | [`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md) | Required | The account's password (see SRP) |

## Result

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Constructors that can be returned : [`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 500 | `AUTH_KEY_UNSYNCHRONIZED` | Internal error, please repeat the method call |
| 400 | `PASSWORD_HASH_INVALID` | The provided password hash is invalid |
| 400 | `SRP_ID_INVALID` | Invalid SRP ID provided |
| 400 | `SRP_PASSWORD_CHANGED` | Password has changed |

## Related

[`auth.checkRecoveryPassword`](../../method/auth.checkRecoveryPassword/README.md) , [`auth.recoverPassword`](../../method/auth.recoverPassword/README.md) , [`auth.requestPasswordRecovery`](../../method/auth.requestPasswordRecovery/README.md)

## Layer history

* [Layer 84](../../layer/84/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Added
