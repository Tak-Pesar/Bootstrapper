[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / resetPasswordRequestedWait

# account.resetPasswordRequestedWait

You successfully requested a password reset, please wait until the specified date before finalizing the reset

```tl
account.resetPasswordRequestedWait#e9effc7d until_date:int = account.ResetPasswordResult;
```

* ID : `#e9effc7d`
* Schema : API , Layer 233
* Added : [Layer 131](../../layer/131/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.resetPasswordRequestedWait/](https://tl.liveproto.dev/constructor/account.resetPasswordRequestedWait/)
* Telegram docs : [core.telegram.org/constructor/account.resetPasswordRequestedWait](https://core.telegram.org/constructor/account.resetPasswordRequestedWait)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `until_date` | `int` | Required | Wait until this date before finalizing the reset |

## Type

[`account.ResetPasswordResult`](../../type/account.ResetPasswordResult/README.md)

Other constructors of this type : [`account.resetPasswordFailedWait`](../../constructor/account.resetPasswordFailedWait/README.md) , [`account.resetPasswordOk`](../../constructor/account.resetPasswordOk/README.md)

## Related

[`account.resetPasswordFailedWait`](../../constructor/account.resetPasswordFailedWait/README.md) , [`account.resetPasswordOk`](../../constructor/account.resetPasswordOk/README.md) , [`account.password`](../../constructor/account.password/README.md) , [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`account.tmpPassword`](../../constructor/account.tmpPassword/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md)

## Layer history

* [Layer 131](../../layer/131/README.md) : Added
