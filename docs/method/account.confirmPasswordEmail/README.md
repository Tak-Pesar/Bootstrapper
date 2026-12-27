[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / confirmPasswordEmail

# account.confirmPasswordEmail

Verify an email to use as 2FA recovery method

```tl
account.confirmPasswordEmail#8fdf1920 code:string = Bool;
```

* ID : `#8fdf1920`
* Schema : API , Layer 233
* Added : [Layer 89](../../layer/89/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.confirmPasswordEmail/](https://tl.liveproto.dev/method/account.confirmPasswordEmail/)
* Telegram docs : [core.telegram.org/method/account.confirmPasswordEmail](https://core.telegram.org/method/account.confirmPasswordEmail)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `code` | `string` | Required | The phone code that was received after setting a recovery email |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CODE_INVALID` | Code invalid |
| 400 | `EMAIL_HASH_EXPIRED` | Email hash expired |

## Related

[`account.cancelPasswordEmail`](../../method/account.cancelPasswordEmail/README.md) , [`account.resendPasswordEmail`](../../method/account.resendPasswordEmail/README.md) , [`account.getPassword`](../../method/account.getPassword/README.md) , [`account.resetPassword`](../../method/account.resetPassword/README.md) , [`account.verifyEmail`](../../method/account.verifyEmail/README.md) , [`account.declinePasswordReset`](../../method/account.declinePasswordReset/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.getTmpPassword`](../../method/account.getTmpPassword/README.md)

## Layer history

* [Layer 89](../../layer/89/README.md) : Added
