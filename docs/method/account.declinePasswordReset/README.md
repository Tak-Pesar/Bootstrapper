[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / declinePasswordReset

# account.declinePasswordReset

Abort a pending 2FA password reset, see here for more info

```tl
account.declinePasswordReset#4c9409f6 = Bool;
```

* ID : `#4c9409f6`
* Schema : API , Layer 233
* Added : [Layer 131](../../layer/131/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.declinePasswordReset/](https://tl.liveproto.dev/method/account.declinePasswordReset/)
* Telegram docs : [core.telegram.org/method/account.declinePasswordReset](https://core.telegram.org/method/account.declinePasswordReset)

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `RESET_REQUEST_MISSING` | No password reset is in progress |

## Related

[`account.resetPassword`](../../method/account.resetPassword/README.md) , [`account.getPassword`](../../method/account.getPassword/README.md) , [`account.cancelPasswordEmail`](../../method/account.cancelPasswordEmail/README.md) , [`account.confirmPasswordEmail`](../../method/account.confirmPasswordEmail/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.getTmpPassword`](../../method/account.getTmpPassword/README.md) , [`account.resendPasswordEmail`](../../method/account.resendPasswordEmail/README.md) , [`account.updatePasswordSettings`](../../method/account.updatePasswordSettings/README.md)

## Layer history

* [Layer 131](../../layer/131/README.md) : Added
