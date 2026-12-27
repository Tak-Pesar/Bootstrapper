[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / sentCodeTypeFlashCall

# auth.sentCodeTypeFlashCall

The code will be sent via a flash phone call, that will be closed immediately. The phone code will then be the phone number itself, just make sure that the phone number matches the specified pattern

```tl
auth.sentCodeTypeFlashCall#ab03c6d9 pattern:string = auth.SentCodeType;
```

* ID : `#ab03c6d9`
* Schema : API , Layer 233
* Added : [Layer 50](../../layer/50/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.sentCodeTypeFlashCall/](https://tl.liveproto.dev/constructor/auth.sentCodeTypeFlashCall/)
* Telegram docs : [core.telegram.org/constructor/auth.sentCodeTypeFlashCall](https://core.telegram.org/constructor/auth.sentCodeTypeFlashCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `pattern` | `string` | Required | pattern to match |

## Type

[`auth.SentCodeType`](../../type/auth.SentCodeType/README.md)

Other constructors of this type : [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeMissedCall`](../../constructor/auth.sentCodeTypeMissedCall/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeSetUpEmailRequired`](../../constructor/auth.sentCodeTypeSetUpEmailRequired/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md) , [`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md)

## Related

[`auth.codeTypeFlashCall`](../../constructor/auth.codeTypeFlashCall/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeMissedCall`](../../constructor/auth.sentCodeTypeMissedCall/README.md) , [`auth.codeTypeCall`](../../constructor/auth.codeTypeCall/README.md) , [`auth.codeTypeMissedCall`](../../constructor/auth.codeTypeMissedCall/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md)

## Layer history

* [Layer 50](../../layer/50/README.md) : Added
