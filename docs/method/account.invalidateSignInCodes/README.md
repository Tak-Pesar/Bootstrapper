[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / invalidateSignInCodes

# account.invalidateSignInCodes

Invalidate the specified login codes, see here for more info

```tl
account.invalidateSignInCodes#ca8ae8ba codes:Vector<string> = Bool;
```

* ID : `#ca8ae8ba`
* Schema : API , Layer 233
* Added : [Layer 159](../../layer/159/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.invalidateSignInCodes/](https://tl.liveproto.dev/method/account.invalidateSignInCodes/)
* Telegram docs : [core.telegram.org/method/account.invalidateSignInCodes](https://core.telegram.org/method/account.invalidateSignInCodes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `codes` | `Vector<string>` | Required | The login codes to invalidate |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`account.sendVerifyEmailCode`](../../method/account.sendVerifyEmailCode/README.md) , [`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md) , [`account.getContactSignUpNotification`](../../method/account.getContactSignUpNotification/README.md) , [`account.setContactSignUpNotification`](../../method/account.setContactSignUpNotification/README.md)

## Layer history

* [Layer 159](../../layer/159/README.md) : Added
