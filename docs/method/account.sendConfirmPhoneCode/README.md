[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / sendConfirmPhoneCode

# account.sendConfirmPhoneCode

Send confirmation code to cancel account deletion, for more info click here

```tl
account.sendConfirmPhoneCode#1b3faa88 hash:string settings:CodeSettings = auth.SentCode;
```

* ID : `#1b3faa88`
* Schema : API , Layer 233
* Added : [Layer 54](../../layer/54/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.sendConfirmPhoneCode/](https://tl.liveproto.dev/method/account.sendConfirmPhoneCode/)
* Telegram docs : [core.telegram.org/method/account.sendConfirmPhoneCode](https://core.telegram.org/method/account.sendConfirmPhoneCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `string` | Required | The hash from the service notification, for more info click here |
| `settings` | [`CodeSettings`](../../type/CodeSettings/README.md) | Required | Phone code settings |

## Result

[`auth.SentCode`](../../type/auth.SentCode/README.md)

Constructors that can be returned : [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `HASH_INVALID` | The provided hash is invalid |

## Related

[`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md) , [`account.confirmPhone`](../../method/account.confirmPhone/README.md) , [`account.sendVerifyEmailCode`](../../method/account.sendVerifyEmailCode/README.md) , [`account.changePhone`](../../method/account.changePhone/README.md) , [`account.verifyPhone`](../../method/account.verifyPhone/README.md) , [`account.invalidateSignInCodes`](../../method/account.invalidateSignInCodes/README.md)

## Layer history

* [Layer 94](../../layer/94/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Added
