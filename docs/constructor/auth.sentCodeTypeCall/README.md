[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / sentCodeTypeCall

# auth.sentCodeTypeCall

The code will be sent via a phone call: a synthesized voice will tell the user which verification code to input

```tl
auth.sentCodeTypeCall#5353e5a7 length:int = auth.SentCodeType;
```

* ID : `#5353e5a7`
* Schema : API , Layer 233
* Added : [Layer 50](../../layer/50/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.sentCodeTypeCall/](https://tl.liveproto.dev/constructor/auth.sentCodeTypeCall/)
* Telegram docs : [core.telegram.org/constructor/auth.sentCodeTypeCall](https://core.telegram.org/constructor/auth.sentCodeTypeCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `length` | `int` | Required | Length of the verification code |

## Type

[`auth.SentCodeType`](../../type/auth.SentCodeType/README.md)

Other constructors of this type : [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) , [`auth.sentCodeTypeMissedCall`](../../constructor/auth.sentCodeTypeMissedCall/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeSetUpEmailRequired`](../../constructor/auth.sentCodeTypeSetUpEmailRequired/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md) , [`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md)

## Related

[`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) , [`auth.sentCodeTypeMissedCall`](../../constructor/auth.sentCodeTypeMissedCall/README.md) , [`auth.codeTypeCall`](../../constructor/auth.codeTypeCall/README.md) , [`auth.codeTypeFlashCall`](../../constructor/auth.codeTypeFlashCall/README.md) , [`auth.codeTypeMissedCall`](../../constructor/auth.codeTypeMissedCall/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md)

## Layer history

* [Layer 50](../../layer/50/README.md) : Added
