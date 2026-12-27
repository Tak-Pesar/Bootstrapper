[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureValueErrorData

# secureValueErrorData

Represents an issue in one of the data fields that was provided by the user. The error is considered resolved when the field's value changes

```tl
secureValueErrorData#e8a40bd9 type:SecureValueType data_hash:bytes field:string text:string = SecureValueError;
```

* ID : `#e8a40bd9`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureValueErrorData/](https://tl.liveproto.dev/constructor/secureValueErrorData/)
* Telegram docs : [core.telegram.org/constructor/secureValueErrorData](https://core.telegram.org/constructor/secureValueErrorData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | [`SecureValueType`](../../type/SecureValueType/README.md) | Required | The section of the user's Telegram Passport which has the error, one of [secureValueTypePersonalDetails](../../constructor/secureValueTypePersonalDetails/README.md), [secureValueTypePassport](../../constructor/secureValueTypePassport/README.md), [secureValueTypeDriverLicense](../../constructor/secureValueTypeDriverLicense/README.md), [secureValueTypeIdentityCard](../../constructor/secureValueTypeIdentityCard/README.md), [secureValueTypeInternalPassport](../../constructor/secureValueTypeInternalPassport/README.md), [secureValueTypeAddress](../../constructor/secureValueTypeAddress/README.md) |
| `data_hash` | `bytes` | Required | Data hash |
| `field` | `string` | Required | Name of the data field which has the error |
| `text` | `string` | Required | Error message |

## Type

[`SecureValueError`](../../type/SecureValueError/README.md)

Other constructors of this type : [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md)

## Related

[`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
