[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / resendPasswordEmail

# account.resendPasswordEmail

Resend the code to verify an email to use as 2FA recovery method

```tl
account.resendPasswordEmail#7a7f2a15 = Bool;
```

* ID : `#7a7f2a15`
* Schema : API , Layer 233
* Added : [Layer 89](../../layer/89/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.resendPasswordEmail/](https://tl.liveproto.dev/method/account.resendPasswordEmail/)
* Telegram docs : [core.telegram.org/method/account.resendPasswordEmail](https://core.telegram.org/method/account.resendPasswordEmail)

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `EMAIL_HASH_EXPIRED` | Email hash expired |

## Related

[`account.cancelPasswordEmail`](../../method/account.cancelPasswordEmail/README.md) , [`account.confirmPasswordEmail`](../../method/account.confirmPasswordEmail/README.md) , [`account.getPassword`](../../method/account.getPassword/README.md) , [`account.resetPassword`](../../method/account.resetPassword/README.md) , [`account.verifyEmail`](../../method/account.verifyEmail/README.md) , [`account.declinePasswordReset`](../../method/account.declinePasswordReset/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.getTmpPassword`](../../method/account.getTmpPassword/README.md)

## Layer history

* [Layer 89](../../layer/89/README.md) : Added
