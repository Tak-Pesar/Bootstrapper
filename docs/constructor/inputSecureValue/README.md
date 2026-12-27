[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputSecureValue

# inputSecureValue

Secure value, for more info see the passport docs

```tl
inputSecureValue#db21d0a7 flags:# type:SecureValueType data:flags.0?SecureData front_side:flags.1?InputSecureFile reverse_side:flags.2?InputSecureFile selfie:flags.3?InputSecureFile translation:flags.6?Vector<InputSecureFile> files:flags.4?Vector<InputSecureFile> plain_data:flags.5?SecurePlainData = InputSecureValue;
```

* ID : `#db21d0a7`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputSecureValue/](https://tl.liveproto.dev/constructor/inputSecureValue/)
* Telegram docs : [core.telegram.org/constructor/inputSecureValue](https://core.telegram.org/constructor/inputSecureValue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `type` | [`SecureValueType`](../../type/SecureValueType/README.md) | Required | Secure passport value type |
| `data` | [`SecureData`](../../type/SecureData/README.md) | Optional `flags.0` | Encrypted Telegram Passport element data |
| `front_side` | [`InputSecureFile`](../../type/InputSecureFile/README.md) | Optional `flags.1` | Encrypted passport file with the front side of the document |
| `reverse_side` | [`InputSecureFile`](../../type/InputSecureFile/README.md) | Optional `flags.2` | Encrypted passport file with the reverse side of the document |
| `selfie` | [`InputSecureFile`](../../type/InputSecureFile/README.md) | Optional `flags.3` | Encrypted passport file with a selfie of the user holding the document |
| `translation` | `Vector<`[`InputSecureFile`](../../type/InputSecureFile/README.md)`>` | Optional `flags.6` | Array of encrypted passport files with translated versions of the provided documents |
| `files` | `Vector<`[`InputSecureFile`](../../type/InputSecureFile/README.md)`>` | Optional `flags.4` | Array of encrypted passport files with photos the of the documents |
| `plain_data` | [`SecurePlainData`](../../type/SecurePlainData/README.md) | Optional `flags.5` | Plaintext verified passport data |

## Type

[`InputSecureValue`](../../type/InputSecureValue/README.md)

## Related

[`secureValue`](../../constructor/secureValue/README.md) , [`inputSecureFile`](../../constructor/inputSecureFile/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueHash`](../../constructor/secureValueHash/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputSecureFileUploaded`](../../constructor/inputSecureFileUploaded/README.md) , [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 81](../../layer/81/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Added
