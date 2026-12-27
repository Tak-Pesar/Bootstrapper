[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / verifyPhone

# account.verifyPhone

Verify a phone number for telegram passport

```tl
account.verifyPhone#4dd3a7f6 phone_number:string phone_code_hash:string phone_code:string = Bool;
```

* ID : `#4dd3a7f6`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.verifyPhone/](https://tl.liveproto.dev/method/account.verifyPhone/)
* Telegram docs : [core.telegram.org/method/account.verifyPhone](https://core.telegram.org/method/account.verifyPhone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_number` | `string` | Required | Phone number |
| `phone_code_hash` | `string` | Required | Phone code hash received from the call to [account.sendVerifyPhoneCode](../../method/account.sendVerifyPhoneCode/README.md) |
| `phone_code` | `string` | Required | Code received after the call to [account.sendVerifyPhoneCode](../../method/account.sendVerifyPhoneCode/README.md) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PHONE_CODE_EMPTY` | phone\_code is missing |
| 400 | `PHONE_CODE_EXPIRED` | The phone code you provided has expired |
| 400 | `PHONE_NUMBER_INVALID` | The phone number is invalid |

## Related

[`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md) , [`account.changePhone`](../../method/account.changePhone/README.md) , [`account.confirmPhone`](../../method/account.confirmPhone/README.md) , [`account.verifyEmail`](../../method/account.verifyEmail/README.md) , [`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`account.sendVerifyEmailCode`](../../method/account.sendVerifyEmailCode/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
