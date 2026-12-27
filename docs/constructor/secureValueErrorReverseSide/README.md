[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureValueErrorReverseSide

# secureValueErrorReverseSide

Represents an issue with the reverse side of a document. The error is considered resolved when the file with reverse side of the document changes

```tl
secureValueErrorReverseSide#868a2aa5 type:SecureValueType file_hash:bytes text:string = SecureValueError;
```

* ID : `#868a2aa5`
* Schema : API , Layer 233
* Added : [Layer 81](../../layer/81/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureValueErrorReverseSide/](https://tl.liveproto.dev/constructor/secureValueErrorReverseSide/)
* Telegram docs : [core.telegram.org/constructor/secureValueErrorReverseSide](https://core.telegram.org/constructor/secureValueErrorReverseSide)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | [`SecureValueType`](../../type/SecureValueType/README.md) | Required | One of [secureValueTypeDriverLicense](../../constructor/secureValueTypeDriverLicense/README.md), [secureValueTypeIdentityCard](../../constructor/secureValueTypeIdentityCard/README.md) |
| `file_hash` | `bytes` | Required | File hash |
| `text` | `string` | Required | Error message |

## Type

[`SecureValueError`](../../type/SecureValueError/README.md)

Other constructors of this type : [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md)

## Related

[`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md)

## Layer history

* [Layer 81](../../layer/81/README.md) : Added
