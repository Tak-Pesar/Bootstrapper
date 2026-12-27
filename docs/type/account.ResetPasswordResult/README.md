[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / ResetPasswordResult

# account.ResetPasswordResult

Result of an [account.resetPassword](../../method/account.resetPassword/README.md) request

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.ResetPasswordResult/](https://tl.liveproto.dev/type/account.ResetPasswordResult/)
* Telegram docs : [core.telegram.org/type/account.ResetPasswordResult](https://core.telegram.org/type/account.ResetPasswordResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.resetPasswordFailedWait`](../../constructor/account.resetPasswordFailedWait/README.md) | `#e3779861` | You recently requested a password reset that was canceled, please wait until the specified date before requesting another reset |
| [`account.resetPasswordRequestedWait`](../../constructor/account.resetPasswordRequestedWait/README.md) | `#e9effc7d` | You successfully requested a password reset, please wait until the specified date before finalizing the reset |
| [`account.resetPasswordOk`](../../constructor/account.resetPasswordOk/README.md) | `#e926d63e` | The 2FA password was reset successfully |

## Signature

```tl
account.resetPasswordFailedWait#e3779861 retry_date:int = account.ResetPasswordResult;
account.resetPasswordRequestedWait#e9effc7d until_date:int = account.ResetPasswordResult;
account.resetPasswordOk#e926d63e = account.ResetPasswordResult;
```

## Used by

### Returned by 1

[`account.resetPassword`](../../method/account.resetPassword/README.md)

## Layer history

* [Layer 131](../../layer/131/README.md) : Added
