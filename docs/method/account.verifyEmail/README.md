[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / verifyEmail

# account.verifyEmail

Verify an email address

```tl
account.verifyEmail#32da4cf purpose:EmailVerifyPurpose verification:EmailVerification = account.EmailVerified;
```

* ID : `#032da4cf`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.verifyEmail/](https://tl.liveproto.dev/method/account.verifyEmail/)
* Telegram docs : [core.telegram.org/method/account.verifyEmail](https://core.telegram.org/method/account.verifyEmail)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `purpose` | [`EmailVerifyPurpose`](../../type/EmailVerifyPurpose/README.md) | Required | Verification purpose |
| `verification` | [`EmailVerification`](../../type/EmailVerification/README.md) | Required | Email verification code or token |

## Result

[`account.EmailVerified`](../../type/account.EmailVerified/README.md)

Constructors that can be returned : [`account.emailVerified`](../../constructor/account.emailVerified/README.md) , [`account.emailVerifiedLogin`](../../constructor/account.emailVerifiedLogin/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CODE_INVALID` | Code invalid |
| 400 | `EMAIL_INVALID` | The specified email is invalid |
| 400 | `EMAIL_NOT_ALLOWED` | The specified email cannot be used to complete the operation |
| 400 | `EMAIL_VERIFY_EXPIRED` | The verification email has expired |
| 400 | `PHONE_CODE_EXPIRED` | The phone code you provided has expired |
| 400 | `PHONE_NUMBER_INVALID` | The phone number is invalid |

## Related

[`account.sendVerifyEmailCode`](../../method/account.sendVerifyEmailCode/README.md) , [`account.verifyPhone`](../../method/account.verifyPhone/README.md) , [`account.cancelPasswordEmail`](../../method/account.cancelPasswordEmail/README.md) , [`account.confirmPasswordEmail`](../../method/account.confirmPasswordEmail/README.md) , [`account.resendPasswordEmail`](../../method/account.resendPasswordEmail/README.md) , [`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Added
