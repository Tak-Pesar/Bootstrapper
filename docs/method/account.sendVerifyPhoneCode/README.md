[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / sendVerifyPhoneCode

# account.sendVerifyPhoneCode

Send the verification phone code for telegram passport

```tl
account.sendVerifyPhoneCode#a5a356f9 phone_number:string settings:CodeSettings = auth.SentCode;
```

* ID : `#a5a356f9`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.sendVerifyPhoneCode/](https://tl.liveproto.dev/method/account.sendVerifyPhoneCode/)
* Telegram docs : [core.telegram.org/method/account.sendVerifyPhoneCode](https://core.telegram.org/method/account.sendVerifyPhoneCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_number` | `string` | Required | The phone number to verify |
| `settings` | [`CodeSettings`](../../type/CodeSettings/README.md) | Required | Phone code settings |

## Result

[`auth.SentCode`](../../type/auth.SentCode/README.md)

Constructors that can be returned : [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PHONE_NUMBER_INVALID` | The phone number is invalid |

## Related

[`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`account.sendVerifyEmailCode`](../../method/account.sendVerifyEmailCode/README.md) , [`account.verifyPhone`](../../method/account.verifyPhone/README.md) , [`account.changePhone`](../../method/account.changePhone/README.md) , [`account.confirmPhone`](../../method/account.confirmPhone/README.md) , [`account.verifyEmail`](../../method/account.verifyEmail/README.md) , [`account.invalidateSignInCodes`](../../method/account.invalidateSignInCodes/README.md)

## Layer history

* [Layer 94](../../layer/94/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Added
