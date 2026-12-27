[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureRequiredType

# secureRequiredType

Required type

```tl
secureRequiredType#829d99da flags:# native_names:flags.0?true selfie_required:flags.1?true translation_required:flags.2?true type:SecureValueType = SecureRequiredType;
```

* ID : `#829d99da`
* Schema : API , Layer 233
* Added : [Layer 85](../../layer/85/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureRequiredType/](https://tl.liveproto.dev/constructor/secureRequiredType/)
* Telegram docs : [core.telegram.org/constructor/secureRequiredType](https://core.telegram.org/constructor/secureRequiredType)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `native_names` | `true` | Flag `flags.0` | Native names |
| `selfie_required` | `true` | Flag `flags.1` | Is a selfie required |
| `translation_required` | `true` | Flag `flags.2` | Is a translation required |
| `type` | [`SecureValueType`](../../type/SecureValueType/README.md) | Required | Secure value type |

## Type

[`SecureRequiredType`](../../type/SecureRequiredType/README.md)

Other constructors of this type : [`secureRequiredTypeOneOf`](../../constructor/secureRequiredTypeOneOf/README.md)

## Related

[`secureRequiredTypeOneOf`](../../constructor/secureRequiredTypeOneOf/README.md) , [`secureValueTypeAddress`](../../constructor/secureValueTypeAddress/README.md) , [`secureValueTypeEmail`](../../constructor/secureValueTypeEmail/README.md) , [`secureValueTypePassport`](../../constructor/secureValueTypePassport/README.md) , [`secureValueTypePhone`](../../constructor/secureValueTypePhone/README.md) , [`secureValueTypeBankStatement`](../../constructor/secureValueTypeBankStatement/README.md) , [`secureValueTypeDriverLicense`](../../constructor/secureValueTypeDriverLicense/README.md) , [`secureValueTypeIdentityCard`](../../constructor/secureValueTypeIdentityCard/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Added
