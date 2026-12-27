[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / requestPasswordRecovery

# auth.requestPasswordRecovery

Request recovery code of a 2FA password, only for accounts with a recovery email configured

```tl
auth.requestPasswordRecovery#d897bc66 = auth.PasswordRecovery;
```

* ID : `#d897bc66`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.requestPasswordRecovery/](https://tl.liveproto.dev/method/auth.requestPasswordRecovery/)
* Telegram docs : [core.telegram.org/method/auth.requestPasswordRecovery](https://core.telegram.org/method/auth.requestPasswordRecovery)

## Result

[`auth.PasswordRecovery`](../../type/auth.PasswordRecovery/README.md)

Constructors that can be returned : [`auth.passwordRecovery`](../../constructor/auth.passwordRecovery/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PASSWORD_EMPTY` | The provided password is empty |
| 400 | `PASSWORD_RECOVERY_NA` | No email was set, can't recover password via email |

## Related

[`auth.checkRecoveryPassword`](../../method/auth.checkRecoveryPassword/README.md) , [`auth.checkPassword`](../../method/auth.checkPassword/README.md) , [`auth.recoverPassword`](../../method/auth.recoverPassword/README.md)

## Layer history

* [Layer 27](../../layer/27/README.md) : Added
