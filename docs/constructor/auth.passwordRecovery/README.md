[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / passwordRecovery

# auth.passwordRecovery

Recovery info of a 2FA password, only for accounts with a recovery email configured

```tl
auth.passwordRecovery#137948a5 email_pattern:string = auth.PasswordRecovery;
```

* ID : `#137948a5`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.passwordRecovery/](https://tl.liveproto.dev/constructor/auth.passwordRecovery/)
* Telegram docs : [core.telegram.org/constructor/auth.passwordRecovery](https://core.telegram.org/constructor/auth.passwordRecovery)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `email_pattern` | `string` | Required | The email to which the recovery code was sent must match this pattern |

## Type

[`auth.PasswordRecovery`](../../type/auth.PasswordRecovery/README.md)

## Layer history

* [Layer 27](../../layer/27/README.md) : Added
