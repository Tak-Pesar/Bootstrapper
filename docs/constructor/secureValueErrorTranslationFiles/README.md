[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureValueErrorTranslationFiles

# secureValueErrorTranslationFiles

Represents an issue with the translated version of a document. The error is considered resolved when a file with the document translation changes

```tl
secureValueErrorTranslationFiles#34636dd8 type:SecureValueType file_hash:Vector<bytes> text:string = SecureValueError;
```

* ID : `#34636dd8`
* Schema : API , Layer 233
* Added : [Layer 85](../../layer/85/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureValueErrorTranslationFiles/](https://tl.liveproto.dev/constructor/secureValueErrorTranslationFiles/)
* Telegram docs : [core.telegram.org/constructor/secureValueErrorTranslationFiles](https://core.telegram.org/constructor/secureValueErrorTranslationFiles)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | [`SecureValueType`](../../type/SecureValueType/README.md) | Required | One of [secureValueTypePersonalDetails](../../constructor/secureValueTypePersonalDetails/README.md), [secureValueTypePassport](../../constructor/secureValueTypePassport/README.md), [secureValueTypeDriverLicense](../../constructor/secureValueTypeDriverLicense/README.md), [secureValueTypeIdentityCard](../../constructor/secureValueTypeIdentityCard/README.md), [secureValueTypeInternalPassport](../../constructor/secureValueTypeInternalPassport/README.md), [secureValueTypeUtilityBill](../../constructor/secureValueTypeUtilityBill/README.md), [secureValueTypeBankStatement](../../constructor/secureValueTypeBankStatement/README.md), [secureValueTypeRentalAgreement](../../constructor/secureValueTypeRentalAgreement/README.md), [secureValueTypePassportRegistration](../../constructor/secureValueTypePassportRegistration/README.md), [secureValueTypeTemporaryRegistration](../../constructor/secureValueTypeTemporaryRegistration/README.md) |
| `file_hash` | `Vector<bytes>` | Required | Hash |
| `text` | `string` | Required | Error message |

## Type

[`SecureValueError`](../../type/SecureValueError/README.md)

Other constructors of this type : [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md)

## Related

[`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Added
