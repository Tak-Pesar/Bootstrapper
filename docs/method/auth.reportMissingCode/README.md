[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / reportMissingCode

# auth.reportMissingCode

Official apps only, reports that the SMS authentication code wasn't delivered

```tl
auth.reportMissingCode#cb9deff6 phone_number:string phone_code_hash:string mnc:string = Bool;
```

* ID : `#cb9deff6`
* Schema : API , Layer 233
* Added : [Layer 179](../../layer/179/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.reportMissingCode/](https://tl.liveproto.dev/method/auth.reportMissingCode/)
* Telegram docs : [core.telegram.org/method/auth.reportMissingCode](https://core.telegram.org/method/auth.reportMissingCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_number` | `string` | Required | Phone number where we were supposed to receive the code |
| `phone_code_hash` | `string` | Required | The phone code hash obtained from [auth.sendCode](../../method/auth.sendCode/README.md) |
| `mnc` | `string` | Required | MNC of the current network operator |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PHONE_NUMBER_INVALID` | The phone number is invalid |

## Related

[`auth.cancelCode`](../../method/auth.cancelCode/README.md) , [`auth.resendCode`](../../method/auth.resendCode/README.md) , [`auth.sendCode`](../../method/auth.sendCode/README.md)

## Layer history

* [Layer 179](../../layer/179/README.md) : Added
