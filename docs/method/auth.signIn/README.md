[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / signIn

# auth.signIn

Signs in a user with a validated phone number

```tl
auth.signIn#8d52a951 flags:# phone_number:string phone_code_hash:string phone_code:flags.0?string email_verification:flags.1?EmailVerification = auth.Authorization;
```

* ID : `#8d52a951`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.signIn/](https://tl.liveproto.dev/method/auth.signIn/)
* Telegram docs : [core.telegram.org/method/auth.signIn](https://core.telegram.org/method/auth.signIn)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `phone_number` | `string` | Required | Phone number in the international format |
| `phone_code_hash` | `string` | Required | SMS-message ID, obtained from [auth.sendCode](../../method/auth.sendCode/README.md) |
| `phone_code` | `string` | Optional `flags.0` | Valid numerical code from the SMS-message |
| `email_verification` | [`EmailVerification`](../../type/EmailVerification/README.md) | Optional `flags.1` | Email verification code or token |

## Result

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Constructors that can be returned : [`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 500 | `AUTH_RESTART` | Restart the authorization process |
| 400 | `PHONE_CODE_EMPTY` | phone\_code is missing |
| 400 | `PHONE_CODE_EXPIRED` | The phone code you provided has expired |
| 400 | `PHONE_CODE_INVALID` | The provided phone code is invalid |
| 406 | `PHONE_NUMBER_INVALID` | The phone number is invalid |
| 400 | `PHONE_NUMBER_UNOCCUPIED` | The phone number is not yet being used |
| 500 | `SIGN_IN_FAILED` | Failure while signing in |
| 406 | `UPDATE_APP_TO_LOGIN` | Please update your client to login |

## Related

[`auth.signUp`](../../method/auth.signUp/README.md) , [`auth.firebasePnvSignUp`](../../method/auth.firebasePnvSignUp/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
