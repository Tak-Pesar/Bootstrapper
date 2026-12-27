[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / authorizationSignUpRequired

# auth.authorizationSignUpRequired

An account with this phone number doesn't exist on telegram: the user has to enter basic information and sign up

```tl
auth.authorizationSignUpRequired#44747e9a flags:# terms_of_service:flags.0?help.TermsOfService = auth.Authorization;
```

* ID : `#44747e9a`
* Schema : API , Layer 233
* Added : [Layer 104](../../layer/104/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.authorizationSignUpRequired/](https://tl.liveproto.dev/constructor/auth.authorizationSignUpRequired/)
* Telegram docs : [core.telegram.org/constructor/auth.authorizationSignUpRequired](https://core.telegram.org/constructor/auth.authorizationSignUpRequired)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `terms_of_service` | [`help.TermsOfService`](../../type/help.TermsOfService/README.md) | Optional `flags.0` | Telegram's terms of service: the user must read and accept the terms of service before signing up to telegram |

## Type

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Other constructors of this type : [`auth.authorization`](../../constructor/auth.authorization/README.md)

## Related

[`auth.sentCodeTypeSetUpEmailRequired`](../../constructor/auth.sentCodeTypeSetUpEmailRequired/README.md) , [`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.exportedAuthorization`](../../constructor/auth.exportedAuthorization/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md)

## Layer history

* [Layer 104](../../layer/104/README.md) : Added
