[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / sentCodeTypeFragmentSms

# auth.sentCodeTypeFragmentSms

The code was delivered via fragment.com

```tl
auth.sentCodeTypeFragmentSms#d9565c39 url:string length:int = auth.SentCodeType;
```

* ID : `#d9565c39`
* Schema : API , Layer 233
* Added : [Layer 150](../../layer/150/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.sentCodeTypeFragmentSms/](https://tl.liveproto.dev/constructor/auth.sentCodeTypeFragmentSms/)
* Telegram docs : [core.telegram.org/constructor/auth.sentCodeTypeFragmentSms](https://core.telegram.org/constructor/auth.sentCodeTypeFragmentSms)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | Open the specified URL to log into fragment.com with the wallet that owns the specified phone number and view the code |
| `length` | `int` | Required | Length of the delivered code |

## Type

[`auth.SentCodeType`](../../type/auth.SentCodeType/README.md)

Other constructors of this type : [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) , [`auth.sentCodeTypeMissedCall`](../../constructor/auth.sentCodeTypeMissedCall/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeSetUpEmailRequired`](../../constructor/auth.sentCodeTypeSetUpEmailRequired/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md) , [`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md)

## Related

[`auth.codeTypeFragmentSms`](../../constructor/auth.codeTypeFragmentSms/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md) , [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md) , [`auth.codeTypeSms`](../../constructor/auth.codeTypeSms/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md)

## Layer history

* [Layer 150](../../layer/150/README.md) : Added
