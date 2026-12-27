[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureValue

# secureValue

Secure value

```tl
secureValue#187fa0ca flags:# type:SecureValueType data:flags.0?SecureData front_side:flags.1?SecureFile reverse_side:flags.2?SecureFile selfie:flags.3?SecureFile translation:flags.6?Vector<SecureFile> files:flags.4?Vector<SecureFile> plain_data:flags.5?SecurePlainData hash:bytes = SecureValue;
```

* ID : `#187fa0ca`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureValue/](https://tl.liveproto.dev/constructor/secureValue/)
* Telegram docs : [core.telegram.org/constructor/secureValue](https://core.telegram.org/constructor/secureValue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `type` | [`SecureValueType`](../../type/SecureValueType/README.md) | Required | Secure passport value type |
| `data` | [`SecureData`](../../type/SecureData/README.md) | Optional `flags.0` | Encrypted Telegram Passport element data |
| `front_side` | [`SecureFile`](../../type/SecureFile/README.md) | Optional `flags.1` | Encrypted passport file with the front side of the document |
| `reverse_side` | [`SecureFile`](../../type/SecureFile/README.md) | Optional `flags.2` | Encrypted passport file with the reverse side of the document |
| `selfie` | [`SecureFile`](../../type/SecureFile/README.md) | Optional `flags.3` | Encrypted passport file with a selfie of the user holding the document |
| `translation` | `Vector<`[`SecureFile`](../../type/SecureFile/README.md)`>` | Optional `flags.6` | Array of encrypted passport files with translated versions of the provided documents |
| `files` | `Vector<`[`SecureFile`](../../type/SecureFile/README.md)`>` | Optional `flags.4` | Array of encrypted passport files with photos the of the documents |
| `plain_data` | [`SecurePlainData`](../../type/SecurePlainData/README.md) | Optional `flags.5` | Plaintext verified passport data |
| `hash` | `bytes` | Required | Data hash |

## Type

[`SecureValue`](../../type/SecureValue/README.md)

## Related

[`inputSecureValue`](../../constructor/inputSecureValue/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueHash`](../../constructor/secureValueHash/README.md) , [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueTypeAddress`](../../constructor/secureValueTypeAddress/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 81](../../layer/81/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Added
