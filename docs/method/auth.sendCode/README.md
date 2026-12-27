[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / sendCode

# auth.sendCode

Send the verification code for login

```tl
auth.sendCode#a677244f phone_number:string api_id:int api_hash:string settings:CodeSettings = auth.SentCode;
```

* ID : `#a677244f`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.sendCode/](https://tl.liveproto.dev/method/auth.sendCode/)
* Telegram docs : [core.telegram.org/method/auth.sendCode](https://core.telegram.org/method/auth.sendCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_number` | `string` | Required | Phone number in international format |
| `api_id` | `int` | Required | Application identifier (see App configuration) |
| `api_hash` | `string` | Required | Application secret hash (see App configuration) |
| `settings` | [`CodeSettings`](../../type/CodeSettings/README.md) | Required | Settings for the code type to send |

## Result

[`auth.SentCode`](../../type/auth.SentCode/README.md)

Constructors that can be returned : [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `API_ID_INVALID` | API ID invalid |
| 400 | `API_ID_PUBLISHED_FLOOD` | This API id was published somewhere, you can't use it now |
| 500 | `AUTH_RESTART` | Restart the authorization process |
| 500 | `AUTH_RESTART_%d` | Internal error (debug info %d), please repeat the method call |
| 400 | `PHONE_NUMBER_APP_SIGNUP_FORBIDDEN` | You can't sign up using this app |
| 400 | `PHONE_NUMBER_BANNED` | The provided phone number is banned from telegram |
| 400 | `PHONE_NUMBER_FLOOD` | You asked for the code too many times |
| 406 | `PHONE_NUMBER_INVALID` | The phone number is invalid |
| 406 | `PHONE_PASSWORD_FLOOD` | You have tried logging in too many times |
| 400 | `PHONE_PASSWORD_PROTECTED` | This phone is password protected |
| 400 | `SMS_CODE_CREATE_FAILED` | An error occurred while creating the SMS code |
| 406 | `UPDATE_APP_TO_LOGIN` | Please update your client to login |

## Related

[`auth.cancelCode`](../../method/auth.cancelCode/README.md) , [`auth.resendCode`](../../method/auth.resendCode/README.md) , [`auth.reportMissingCode`](../../method/auth.reportMissingCode/README.md)

## Layer history

* [Layer 94](../../layer/94/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 50](../../layer/50/README.md) : Changed
* [Layer 5](../../layer/5/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
