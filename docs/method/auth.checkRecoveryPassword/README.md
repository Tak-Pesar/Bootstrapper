[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / checkRecoveryPassword

# auth.checkRecoveryPassword

Check if the 2FA recovery code sent using [auth.requestPasswordRecovery](../../method/auth.requestPasswordRecovery/README.md) is valid, before passing it to [auth.recoverPassword](../../method/auth.recoverPassword/README.md)

```tl
auth.checkRecoveryPassword#d36bf79 code:string = Bool;
```

* ID : `#0d36bf79`
* Schema : API , Layer 233
* Added : [Layer 131](../../layer/131/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.checkRecoveryPassword/](https://tl.liveproto.dev/method/auth.checkRecoveryPassword/)
* Telegram docs : [core.telegram.org/method/auth.checkRecoveryPassword](https://core.telegram.org/method/auth.checkRecoveryPassword)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `code` | `string` | Required | Code received via email |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CODE_EMPTY` | The provided code is empty |
| 400 | `PASSWORD_RECOVERY_EXPIRED` | The recovery code has expired |

## Related

[`auth.requestPasswordRecovery`](../../method/auth.requestPasswordRecovery/README.md) , [`auth.checkPassword`](../../method/auth.checkPassword/README.md) , [`auth.recoverPassword`](../../method/auth.recoverPassword/README.md)

## Layer history

* [Layer 131](../../layer/131/README.md) : Added
