[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / setContactSignUpNotification

# account.setContactSignUpNotification

Toggle contact sign up notifications

```tl
account.setContactSignUpNotification#cff43f61 silent:Bool = Bool;
```

* ID : `#cff43f61`
* Schema : API , Layer 233
* Added : [Layer 90](../../layer/90/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.setContactSignUpNotification/](https://tl.liveproto.dev/method/account.setContactSignUpNotification/)
* Telegram docs : [core.telegram.org/method/account.setContactSignUpNotification](https://core.telegram.org/method/account.setContactSignUpNotification)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `silent` | [`Bool`](../../type/Bool/README.md) | Required | Whether to disable contact sign up notifications |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.getContactSignUpNotification`](../../method/account.getContactSignUpNotification/README.md) , [`account.invalidateSignInCodes`](../../method/account.invalidateSignInCodes/README.md)

## Layer history

* [Layer 90](../../layer/90/README.md) : Added
