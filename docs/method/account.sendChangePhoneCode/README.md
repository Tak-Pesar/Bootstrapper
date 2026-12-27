[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / sendChangePhoneCode

# account.sendChangePhoneCode

Verify a new phone number to associate to the current account

```tl
account.sendChangePhoneCode#82574ae5 phone_number:string settings:CodeSettings = auth.SentCode;
```

* ID : `#82574ae5`
* Schema : API , Layer 233
* Added : [Layer 20](../../layer/20/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.sendChangePhoneCode/](https://tl.liveproto.dev/method/account.sendChangePhoneCode/)
* Telegram docs : [core.telegram.org/method/account.sendChangePhoneCode](https://core.telegram.org/method/account.sendChangePhoneCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_number` | `string` | Required | New phone number |
| `settings` | [`CodeSettings`](../../type/CodeSettings/README.md) | Required | Phone code settings |

## Result

[`auth.SentCode`](../../type/auth.SentCode/README.md)

Constructors that can be returned : [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `FRESH_CHANGE_PHONE_FORBIDDEN` | You can't change phone number right after logging in, please wait at least 24 hours |
| 400 | `PHONE_NUMBER_BANNED` | The provided phone number is banned from telegram |
| 406 | `PHONE_NUMBER_INVALID` | The phone number is invalid |
| 400 | `PHONE_NUMBER_OCCUPIED` | The phone number is already in use |

## Related

[`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md) , [`account.changePhone`](../../method/account.changePhone/README.md) , [`account.sendVerifyEmailCode`](../../method/account.sendVerifyEmailCode/README.md) , [`account.confirmPhone`](../../method/account.confirmPhone/README.md) , [`account.verifyPhone`](../../method/account.verifyPhone/README.md) , [`account.invalidateSignInCodes`](../../method/account.invalidateSignInCodes/README.md)

## Layer history

* [Layer 94](../../layer/94/README.md) : Changed
* [Layer 50](../../layer/50/README.md) : Changed
* [Layer 20](../../layer/20/README.md) : Added
