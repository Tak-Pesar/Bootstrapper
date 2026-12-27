[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / cancelCode

# auth.cancelCode

Cancel the login verification code

```tl
auth.cancelCode#1f040578 phone_number:string phone_code_hash:string = Bool;
```

* ID : `#1f040578`
* Schema : API , Layer 233
* Added : [Layer 50](../../layer/50/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.cancelCode/](https://tl.liveproto.dev/method/auth.cancelCode/)
* Telegram docs : [core.telegram.org/method/auth.cancelCode](https://core.telegram.org/method/auth.cancelCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_number` | `string` | Required | Phone number |
| `phone_code_hash` | `string` | Required | Phone code hash from [auth.sendCode](../../method/auth.sendCode/README.md) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PHONE_CODE_EXPIRED` | The phone code you provided has expired |
| 406 | `PHONE_NUMBER_INVALID` | The phone number is invalid |

## Related

[`auth.resendCode`](../../method/auth.resendCode/README.md) , [`auth.sendCode`](../../method/auth.sendCode/README.md) , [`auth.reportMissingCode`](../../method/auth.reportMissingCode/README.md)

## Layer history

* [Layer 50](../../layer/50/README.md) : Added
