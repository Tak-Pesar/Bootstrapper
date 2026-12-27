[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / sentCodeTypeSmsPhrase

# auth.sentCodeTypeSmsPhrase

The code was sent via SMS as a secret phrase starting with the word specified in beginning

```tl
auth.sentCodeTypeSmsPhrase#b37794af flags:# beginning:flags.0?string = auth.SentCodeType;
```

* ID : `#b37794af`
* Schema : API , Layer 233
* Added : [Layer 179](../../layer/179/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.sentCodeTypeSmsPhrase/](https://tl.liveproto.dev/constructor/auth.sentCodeTypeSmsPhrase/)
* Telegram docs : [core.telegram.org/constructor/auth.sentCodeTypeSmsPhrase](https://core.telegram.org/constructor/auth.sentCodeTypeSmsPhrase)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `beginning` | `string` | Optional `flags.0` | If set, the secret phrase (and the SMS) starts with this word |

## Type

[`auth.SentCodeType`](../../type/auth.SentCodeType/README.md)

Other constructors of this type : [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) , [`auth.sentCodeTypeMissedCall`](../../constructor/auth.sentCodeTypeMissedCall/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeSetUpEmailRequired`](../../constructor/auth.sentCodeTypeSetUpEmailRequired/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md)

## Related

[`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) , [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md) , [`auth.codeTypeSms`](../../constructor/auth.codeTypeSms/README.md) , [`auth.codeTypeFragmentSms`](../../constructor/auth.codeTypeFragmentSms/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md)

## Layer history

* [Layer 179](../../layer/179/README.md) : Added
