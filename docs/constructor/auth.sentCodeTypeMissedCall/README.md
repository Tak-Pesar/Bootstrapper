[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / sentCodeTypeMissedCall

# auth.sentCodeTypeMissedCall

The code will be sent via a flash phone call, that will be closed immediately. The last digits of the phone number that calls are the code that must be entered manually by the user

```tl
auth.sentCodeTypeMissedCall#82006484 prefix:string length:int = auth.SentCodeType;
```

* ID : `#82006484`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.sentCodeTypeMissedCall/](https://tl.liveproto.dev/constructor/auth.sentCodeTypeMissedCall/)
* Telegram docs : [core.telegram.org/constructor/auth.sentCodeTypeMissedCall](https://core.telegram.org/constructor/auth.sentCodeTypeMissedCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `prefix` | `string` | Required | Prefix of the phone number from which the call will be made |
| `length` | `int` | Required | Length of the verification code |

## Type

[`auth.SentCodeType`](../../type/auth.SentCodeType/README.md)

Other constructors of this type : [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeSetUpEmailRequired`](../../constructor/auth.sentCodeTypeSetUpEmailRequired/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md) , [`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md)

## Related

[`auth.codeTypeMissedCall`](../../constructor/auth.codeTypeMissedCall/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) , [`auth.codeTypeCall`](../../constructor/auth.codeTypeCall/README.md) , [`auth.codeTypeFlashCall`](../../constructor/auth.codeTypeFlashCall/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Added
