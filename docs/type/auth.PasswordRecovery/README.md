[Overview](../../README.md) / [Types](../../types.md) / [auth](../../types.md#auth) / PasswordRecovery

# auth.PasswordRecovery

Recovery info of a 2FA password, only for accounts with a recovery email configured

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/auth.PasswordRecovery/](https://tl.liveproto.dev/type/auth.PasswordRecovery/)
* Telegram docs : [core.telegram.org/type/auth.PasswordRecovery](https://core.telegram.org/type/auth.PasswordRecovery)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`auth.passwordRecovery`](../../constructor/auth.passwordRecovery/README.md) | `#137948a5` | Recovery info of a 2FA password, only for accounts with a recovery email configured |

## Signature

```tl
auth.passwordRecovery#137948a5 email_pattern:string = auth.PasswordRecovery;
```

## Used by

### Returned by 1

[`auth.requestPasswordRecovery`](../../method/auth.requestPasswordRecovery/README.md)

## Layer history

* [Layer 27](../../layer/27/README.md) : Added
