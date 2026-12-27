[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / confirmPhone

# account.confirmPhone

Confirm a phone number to cancel account deletion, for more info click here

```tl
account.confirmPhone#5f2178c3 phone_code_hash:string phone_code:string = Bool;
```

* ID : `#5f2178c3`
* Schema : API , Layer 233
* Added : [Layer 54](../../layer/54/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.confirmPhone/](https://tl.liveproto.dev/method/account.confirmPhone/)
* Telegram docs : [core.telegram.org/method/account.confirmPhone](https://core.telegram.org/method/account.confirmPhone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_code_hash` | `string` | Required | Phone code hash, for more info click here |
| `phone_code` | `string` | Required | SMS code, for more info click here |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CODE_HASH_INVALID` | Code hash invalid |
| 400 | `PHONE_CODE_EMPTY` | phone\_code is missing |

## Related

[`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`account.changePhone`](../../method/account.changePhone/README.md) , [`account.verifyPhone`](../../method/account.verifyPhone/README.md) , [`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md)

## Layer history

* [Layer 54](../../layer/54/README.md) : Added
