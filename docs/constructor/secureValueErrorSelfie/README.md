[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureValueErrorSelfie

# secureValueErrorSelfie

Represents an issue with the selfie with a document. The error is considered resolved when the file with the selfie changes

```tl
secureValueErrorSelfie#e537ced6 type:SecureValueType file_hash:bytes text:string = SecureValueError;
```

* ID : `#e537ced6`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureValueErrorSelfie/](https://tl.liveproto.dev/constructor/secureValueErrorSelfie/)
* Telegram docs : [core.telegram.org/constructor/secureValueErrorSelfie](https://core.telegram.org/constructor/secureValueErrorSelfie)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | [`SecureValueType`](../../type/SecureValueType/README.md) | Required | One of [secureValueTypePassport](../../constructor/secureValueTypePassport/README.md), [secureValueTypeDriverLicense](../../constructor/secureValueTypeDriverLicense/README.md), [secureValueTypeIdentityCard](../../constructor/secureValueTypeIdentityCard/README.md), [secureValueTypeInternalPassport](../../constructor/secureValueTypeInternalPassport/README.md) |
| `file_hash` | `bytes` | Required | File hash |
| `text` | `string` | Required | Error message |

## Type

[`SecureValueError`](../../type/SecureValueError/README.md)

Other constructors of this type : [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md)

## Related

[`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
