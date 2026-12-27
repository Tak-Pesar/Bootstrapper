[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureValueErrorFile

# secureValueErrorFile

Represents an issue with a document scan. The error is considered resolved when the file with the document scan changes

```tl
secureValueErrorFile#7a700873 type:SecureValueType file_hash:bytes text:string = SecureValueError;
```

* ID : `#7a700873`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureValueErrorFile/](https://tl.liveproto.dev/constructor/secureValueErrorFile/)
* Telegram docs : [core.telegram.org/constructor/secureValueErrorFile](https://core.telegram.org/constructor/secureValueErrorFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | [`SecureValueType`](../../type/SecureValueType/README.md) | Required | One of [secureValueTypeUtilityBill](../../constructor/secureValueTypeUtilityBill/README.md), [secureValueTypeBankStatement](../../constructor/secureValueTypeBankStatement/README.md), [secureValueTypeRentalAgreement](../../constructor/secureValueTypeRentalAgreement/README.md), [secureValueTypePassportRegistration](../../constructor/secureValueTypePassportRegistration/README.md), [secureValueTypeTemporaryRegistration](../../constructor/secureValueTypeTemporaryRegistration/README.md) |
| `file_hash` | `bytes` | Required | File hash |
| `text` | `string` | Required | Error message |

## Type

[`SecureValueError`](../../type/SecureValueError/README.md)

Other constructors of this type : [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md)

## Related

[`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
