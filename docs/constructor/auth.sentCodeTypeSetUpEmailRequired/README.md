[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / sentCodeTypeSetUpEmailRequired

# auth.sentCodeTypeSetUpEmailRequired

The user should add and verify an email address in order to login as described here

```tl
auth.sentCodeTypeSetUpEmailRequired#a5491dea flags:# apple_signin_allowed:flags.0?true google_signin_allowed:flags.1?true = auth.SentCodeType;
```

* ID : `#a5491dea`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.sentCodeTypeSetUpEmailRequired/](https://tl.liveproto.dev/constructor/auth.sentCodeTypeSetUpEmailRequired/)
* Telegram docs : [core.telegram.org/constructor/auth.sentCodeTypeSetUpEmailRequired](https://core.telegram.org/constructor/auth.sentCodeTypeSetUpEmailRequired)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `apple_signin_allowed` | `true` | Flag `flags.0` | Whether authorization through Apple ID is allowed |
| `google_signin_allowed` | `true` | Flag `flags.1` | Whether authorization through Google ID is allowed |

## Type

[`auth.SentCodeType`](../../type/auth.SentCodeType/README.md)

Other constructors of this type : [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) , [`auth.sentCodeTypeMissedCall`](../../constructor/auth.sentCodeTypeMissedCall/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md) , [`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md)

## Related

[`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
