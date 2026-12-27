[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / tmpPassword

# account.tmpPassword

Temporary payment password

```tl
account.tmpPassword#db64fd34 tmp_password:bytes valid_until:int = account.TmpPassword;
```

* ID : `#db64fd34`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.tmpPassword/](https://tl.liveproto.dev/constructor/account.tmpPassword/)
* Telegram docs : [core.telegram.org/constructor/account.tmpPassword](https://core.telegram.org/constructor/account.tmpPassword)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `tmp_password` | `bytes` | Required | Temporary password |
| `valid_until` | `int` | Required | Validity period |

## Type

[`account.TmpPassword`](../../type/account.TmpPassword/README.md)

## Related

[`account.password`](../../constructor/account.password/README.md) , [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) , [`account.resetPasswordOk`](../../constructor/account.resetPasswordOk/README.md) , [`account.resetPasswordFailedWait`](../../constructor/account.resetPasswordFailedWait/README.md) , [`account.resetPasswordRequestedWait`](../../constructor/account.resetPasswordRequestedWait/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
