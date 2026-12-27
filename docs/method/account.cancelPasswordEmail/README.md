[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / cancelPasswordEmail

# account.cancelPasswordEmail

Cancel the code that was sent to verify an email to use as 2FA recovery method

```tl
account.cancelPasswordEmail#c1cbd5b6 = Bool;
```

* ID : `#c1cbd5b6`
* Schema : API , Layer 233
* Added : [Layer 89](../../layer/89/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.cancelPasswordEmail/](https://tl.liveproto.dev/method/account.cancelPasswordEmail/)
* Telegram docs : [core.telegram.org/method/account.cancelPasswordEmail](https://core.telegram.org/method/account.cancelPasswordEmail)

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `EMAIL_HASH_EXPIRED` | Email hash expired |

## Related

[`account.confirmPasswordEmail`](../../method/account.confirmPasswordEmail/README.md) , [`account.resendPasswordEmail`](../../method/account.resendPasswordEmail/README.md) , [`account.getPassword`](../../method/account.getPassword/README.md) , [`account.resetPassword`](../../method/account.resetPassword/README.md) , [`account.verifyEmail`](../../method/account.verifyEmail/README.md) , [`account.declinePasswordReset`](../../method/account.declinePasswordReset/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.getTmpPassword`](../../method/account.getTmpPassword/README.md)

## Layer history

* [Layer 89](../../layer/89/README.md) : Added
