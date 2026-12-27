[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / sentCodeTypeSmsWord

# auth.sentCodeTypeSmsWord

The code was sent via SMS as a secret word, starting with the letter specified in beginning

```tl
auth.sentCodeTypeSmsWord#a416ac81 flags:# beginning:flags.0?string = auth.SentCodeType;
```

* ID : `#a416ac81`
* Schema : API , Layer 233
* Added : [Layer 179](../../layer/179/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.sentCodeTypeSmsWord/](https://tl.liveproto.dev/constructor/auth.sentCodeTypeSmsWord/)
* Telegram docs : [core.telegram.org/constructor/auth.sentCodeTypeSmsWord](https://core.telegram.org/constructor/auth.sentCodeTypeSmsWord)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `beginning` | `string` | Optional `flags.0` | If set, the secret word in the sent SMS (which may contain multiple words) starts with this letter |

## Type

[`auth.SentCodeType`](../../type/auth.SentCodeType/README.md)

Other constructors of this type : [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) , [`auth.sentCodeTypeMissedCall`](../../constructor/auth.sentCodeTypeMissedCall/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeSetUpEmailRequired`](../../constructor/auth.sentCodeTypeSetUpEmailRequired/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md)

## Related

[`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) , [`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md) , [`auth.codeTypeSms`](../../constructor/auth.codeTypeSms/README.md) , [`auth.codeTypeFragmentSms`](../../constructor/auth.codeTypeFragmentSms/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md)

## Layer history

* [Layer 179](../../layer/179/README.md) : Added
