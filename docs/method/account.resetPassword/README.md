[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / resetPassword

# account.resetPassword

Initiate a 2FA password reset: can only be used if the user is already logged-in, see here for more info

```tl
account.resetPassword#9308ce1b = account.ResetPasswordResult;
```

* ID : `#9308ce1b`
* Schema : API , Layer 233
* Added : [Layer 131](../../layer/131/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.resetPassword/](https://tl.liveproto.dev/method/account.resetPassword/)
* Telegram docs : [core.telegram.org/method/account.resetPassword](https://core.telegram.org/method/account.resetPassword)

## Result

[`account.ResetPasswordResult`](../../type/account.ResetPasswordResult/README.md)

Constructors that can be returned : [`account.resetPasswordFailedWait`](../../constructor/account.resetPasswordFailedWait/README.md) , [`account.resetPasswordRequestedWait`](../../constructor/account.resetPasswordRequestedWait/README.md) , [`account.resetPasswordOk`](../../constructor/account.resetPasswordOk/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PASSWORD_EMPTY` | The provided password is empty |

## Related

[`account.declinePasswordReset`](../../method/account.declinePasswordReset/README.md) , [`account.getPassword`](../../method/account.getPassword/README.md) , [`account.cancelPasswordEmail`](../../method/account.cancelPasswordEmail/README.md) , [`account.confirmPasswordEmail`](../../method/account.confirmPasswordEmail/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.getTmpPassword`](../../method/account.getTmpPassword/README.md) , [`account.resendPasswordEmail`](../../method/account.resendPasswordEmail/README.md) , [`account.updatePasswordSettings`](../../method/account.updatePasswordSettings/README.md)

## Layer history

* [Layer 131](../../layer/131/README.md) : Added
