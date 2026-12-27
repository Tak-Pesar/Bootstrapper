[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / resendCode

# auth.resendCode

Resend the login code via another medium, the phone code type is determined by the return value of the previous [auth.sendCode](../../method/auth.sendCode/README.md)/auth.resendCode: see login for more info

```tl
auth.resendCode#cae47523 flags:# phone_number:string phone_code_hash:string reason:flags.0?string = auth.SentCode;
```

* ID : `#cae47523`
* Schema : API , Layer 233
* Added : [Layer 50](../../layer/50/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.resendCode/](https://tl.liveproto.dev/method/auth.resendCode/)
* Telegram docs : [core.telegram.org/method/auth.resendCode](https://core.telegram.org/method/auth.resendCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `phone_number` | `string` | Required | The phone number |
| `phone_code_hash` | `string` | Required | The phone code hash obtained from [auth.sendCode](../../method/auth.sendCode/README.md) |
| `reason` | `string` | Optional `flags.0` | Official clients only, used if the device integrity verification failed, and no secret could be obtained to invoke [auth.requestFirebaseSms](../../method/auth.requestFirebaseSms/README.md): in this case, the device integrity verification failure reason must be passed here |

## Result

[`auth.SentCode`](../../type/auth.SentCode/README.md)

Constructors that can be returned : [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `EMAIL_INSTALL_MISSING` | Attempting to send a code to the recovery email, but no email is configured |
| 400 | `PHONE_CODE_EMPTY` | phone\_code is missing |
| 400 | `PHONE_CODE_EXPIRED` | The phone code you provided has expired |
| 400 | `PHONE_CODE_HASH_EMPTY` | phone\_code\_hash is missing |
| 406 | `PHONE_NUMBER_INVALID` | The phone number is invalid |
| 406 | `SEND_CODE_UNAVAILABLE` | Returned when all available options for this type of number were already used (e.g. flash-call, then SMS, then this error might be returned to trigger a second resend) |

## Related

[`auth.cancelCode`](../../method/auth.cancelCode/README.md) , [`auth.sendCode`](../../method/auth.sendCode/README.md) , [`auth.reportMissingCode`](../../method/auth.reportMissingCode/README.md)

## Layer history

* [Layer 180](../../layer/180/README.md) : Changed
* [Layer 50](../../layer/50/README.md) : Added
