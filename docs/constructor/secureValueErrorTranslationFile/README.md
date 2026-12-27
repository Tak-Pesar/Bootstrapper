[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureValueErrorTranslationFile

# secureValueErrorTranslationFile

Represents an issue with one of the files that constitute the translation of a document. The error is considered resolved when the file changes

```tl
secureValueErrorTranslationFile#a1144770 type:SecureValueType file_hash:bytes text:string = SecureValueError;
```

* ID : `#a1144770`
* Schema : API , Layer 233
* Added : [Layer 85](../../layer/85/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureValueErrorTranslationFile/](https://tl.liveproto.dev/constructor/secureValueErrorTranslationFile/)
* Telegram docs : [core.telegram.org/constructor/secureValueErrorTranslationFile](https://core.telegram.org/constructor/secureValueErrorTranslationFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | [`SecureValueType`](../../type/SecureValueType/README.md) | Required | One of [secureValueTypePersonalDetails](../../constructor/secureValueTypePersonalDetails/README.md), [secureValueTypePassport](../../constructor/secureValueTypePassport/README.md), [secureValueTypeDriverLicense](../../constructor/secureValueTypeDriverLicense/README.md), [secureValueTypeIdentityCard](../../constructor/secureValueTypeIdentityCard/README.md), [secureValueTypeInternalPassport](../../constructor/secureValueTypeInternalPassport/README.md), [secureValueTypeUtilityBill](../../constructor/secureValueTypeUtilityBill/README.md), [secureValueTypeBankStatement](../../constructor/secureValueTypeBankStatement/README.md), [secureValueTypeRentalAgreement](../../constructor/secureValueTypeRentalAgreement/README.md), [secureValueTypePassportRegistration](../../constructor/secureValueTypePassportRegistration/README.md), [secureValueTypeTemporaryRegistration](../../constructor/secureValueTypeTemporaryRegistration/README.md) |
| `file_hash` | `bytes` | Required | File hash |
| `text` | `string` | Required | Error message |

## Type

[`SecureValueError`](../../type/SecureValueError/README.md)

Other constructors of this type : [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md)

## Related

[`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Added
