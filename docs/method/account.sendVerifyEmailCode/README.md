[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / sendVerifyEmailCode

# account.sendVerifyEmailCode

Send an email verification code

```tl
account.sendVerifyEmailCode#98e037bb purpose:EmailVerifyPurpose email:string = account.SentEmailCode;
```

* ID : `#98e037bb`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.sendVerifyEmailCode/](https://tl.liveproto.dev/method/account.sendVerifyEmailCode/)
* Telegram docs : [core.telegram.org/method/account.sendVerifyEmailCode](https://core.telegram.org/method/account.sendVerifyEmailCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `purpose` | [`EmailVerifyPurpose`](../../type/EmailVerifyPurpose/README.md) | Required | Verification purpose |
| `email` | `string` | Required | The email where to send the code |

## Result

[`account.SentEmailCode`](../../type/account.SentEmailCode/README.md)

Constructors that can be returned : [`account.sentEmailCode`](../../constructor/account.sentEmailCode/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `EMAIL_INVALID` | The specified email is invalid |
| 400 | `EMAIL_NOT_ALLOWED` | The specified email cannot be used to complete the operation |
| 400 | `EMAIL_NOT_SETUP` | In order to change the login email with [emailVerifyPurposeLoginChange](../../constructor/emailVerifyPurposeLoginChange/README.md), an existing login email must already be set using [emailVerifyPurposeLoginSetup](../../constructor/emailVerifyPurposeLoginSetup/README.md) |
| 400 | `PHONE_CODE_EMPTY` | phone\_code is missing |
| 400 | `PHONE_HASH_EXPIRED` | An invalid or expired phone\_code\_hash was provided |
| 400 | `PHONE_NUMBER_INVALID` | The phone number is invalid |

## Related

[`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md) , [`account.verifyEmail`](../../method/account.verifyEmail/README.md) , [`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`account.verifyPhone`](../../method/account.verifyPhone/README.md) , [`account.cancelPasswordEmail`](../../method/account.cancelPasswordEmail/README.md) , [`account.confirmPasswordEmail`](../../method/account.confirmPasswordEmail/README.md) , [`account.resendPasswordEmail`](../../method/account.resendPasswordEmail/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Added
