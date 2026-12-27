[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / resetPasswordFailedWait

# account.resetPasswordFailedWait

You recently requested a password reset that was canceled, please wait until the specified date before requesting another reset

```tl
account.resetPasswordFailedWait#e3779861 retry_date:int = account.ResetPasswordResult;
```

* ID : `#e3779861`
* Schema : API , Layer 233
* Added : [Layer 131](../../layer/131/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.resetPasswordFailedWait/](https://tl.liveproto.dev/constructor/account.resetPasswordFailedWait/)
* Telegram docs : [core.telegram.org/constructor/account.resetPasswordFailedWait](https://core.telegram.org/constructor/account.resetPasswordFailedWait)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `retry_date` | `int` | Required | Wait until this date before requesting another reset |

## Type

[`account.ResetPasswordResult`](../../type/account.ResetPasswordResult/README.md)

Other constructors of this type : [`account.resetPasswordRequestedWait`](../../constructor/account.resetPasswordRequestedWait/README.md) , [`account.resetPasswordOk`](../../constructor/account.resetPasswordOk/README.md)

## Related

[`account.resetPasswordRequestedWait`](../../constructor/account.resetPasswordRequestedWait/README.md) , [`account.resetPasswordOk`](../../constructor/account.resetPasswordOk/README.md) , [`account.password`](../../constructor/account.password/README.md) , [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`account.tmpPassword`](../../constructor/account.tmpPassword/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md)

## Layer history

* [Layer 131](../../layer/131/README.md) : Added
