[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureValueErrorFiles

# secureValueErrorFiles

Represents an issue with a list of scans. The error is considered resolved when the list of files containing the scans changes

```tl
secureValueErrorFiles#666220e9 type:SecureValueType file_hash:Vector<bytes> text:string = SecureValueError;
```

* ID : `#666220e9`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureValueErrorFiles/](https://tl.liveproto.dev/constructor/secureValueErrorFiles/)
* Telegram docs : [core.telegram.org/constructor/secureValueErrorFiles](https://core.telegram.org/constructor/secureValueErrorFiles)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | [`SecureValueType`](../../type/SecureValueType/README.md) | Required | One of [secureValueTypeUtilityBill](../../constructor/secureValueTypeUtilityBill/README.md), [secureValueTypeBankStatement](../../constructor/secureValueTypeBankStatement/README.md), [secureValueTypeRentalAgreement](../../constructor/secureValueTypeRentalAgreement/README.md), [secureValueTypePassportRegistration](../../constructor/secureValueTypePassportRegistration/README.md), [secureValueTypeTemporaryRegistration](../../constructor/secureValueTypeTemporaryRegistration/README.md) |
| `file_hash` | `Vector<bytes>` | Required | File hash |
| `text` | `string` | Required | Error message |

## Type

[`SecureValueError`](../../type/SecureValueError/README.md)

Other constructors of this type : [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md)

## Related

[`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
