[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / changePhone

# account.changePhone

Change the phone number of the current account

```tl
account.changePhone#70c32edb phone_number:string phone_code_hash:string phone_code:string = User;
```

* ID : `#70c32edb`
* Schema : API , Layer 233
* Added : [Layer 20](../../layer/20/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.changePhone/](https://tl.liveproto.dev/method/account.changePhone/)
* Telegram docs : [core.telegram.org/method/account.changePhone](https://core.telegram.org/method/account.changePhone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_number` | `string` | Required | New phone number |
| `phone_code_hash` | `string` | Required | Phone code hash received when calling [account.sendChangePhoneCode](../../method/account.sendChangePhoneCode/README.md) |
| `phone_code` | `string` | Required | Phone code received when calling [account.sendChangePhoneCode](../../method/account.sendChangePhoneCode/README.md) |

## Result

[`User`](../../type/User/README.md)

Constructors that can be returned : [`userEmpty`](../../constructor/userEmpty/README.md) , [`user`](../../constructor/user/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PHONE_CODE_EMPTY` | phone\_code is missing |
| 400 | `PHONE_CODE_EXPIRED` | The phone code you provided has expired |
| 400 | `PHONE_CODE_INVALID` | The provided phone code is invalid |
| 406 | `PHONE_NUMBER_INVALID` | The phone number is invalid |
| 400 | `PHONE_NUMBER_OCCUPIED` | The phone number is already in use |

## Related

[`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`account.confirmPhone`](../../method/account.confirmPhone/README.md) , [`account.verifyPhone`](../../method/account.verifyPhone/README.md) , [`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md)

## Layer history

* [Layer 20](../../layer/20/README.md) : Added
