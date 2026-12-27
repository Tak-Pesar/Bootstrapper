[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SecureValueError

# SecureValueError

Secure value error

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SecureValueError/](https://tl.liveproto.dev/type/SecureValueError/)
* Telegram docs : [core.telegram.org/type/SecureValueError](https://core.telegram.org/type/SecureValueError)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) | `#e8a40bd9` | Represents an issue in one of the data fields that was provided by the user. The error is considered resolved when the field's value changes |
| [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) | `#00be3dfa` | Represents an issue with the front side of a document. The error is considered resolved when the file with the front side of the document changes |
| [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md) | `#868a2aa5` | Represents an issue with the reverse side of a document. The error is considered resolved when the file with reverse side of the document changes |
| [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) | `#e537ced6` | Represents an issue with the selfie with a document. The error is considered resolved when the file with the selfie changes |
| [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) | `#7a700873` | Represents an issue with a document scan. The error is considered resolved when the file with the document scan changes |
| [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) | `#666220e9` | Represents an issue with a list of scans. The error is considered resolved when the list of files containing the scans changes |
| [`secureValueError`](../../constructor/secureValueError/README.md) | `#869d758f` | Secure value error |
| [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) | `#a1144770` | Represents an issue with one of the files that constitute the translation of a document. The error is considered resolved when the file changes |
| [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md) | `#34636dd8` | Represents an issue with the translated version of a document. The error is considered resolved when a file with the document translation changes |

## Signature

```tl
secureValueErrorData#e8a40bd9 type:SecureValueType data_hash:bytes field:string text:string = SecureValueError;
secureValueErrorFrontSide#be3dfa type:SecureValueType file_hash:bytes text:string = SecureValueError;
secureValueErrorReverseSide#868a2aa5 type:SecureValueType file_hash:bytes text:string = SecureValueError;
secureValueErrorSelfie#e537ced6 type:SecureValueType file_hash:bytes text:string = SecureValueError;
secureValueErrorFile#7a700873 type:SecureValueType file_hash:bytes text:string = SecureValueError;
secureValueErrorFiles#666220e9 type:SecureValueType file_hash:Vector<bytes> text:string = SecureValueError;
secureValueError#869d758f type:SecureValueType hash:bytes text:string = SecureValueError;
secureValueErrorTranslationFile#a1144770 type:SecureValueType file_hash:bytes text:string = SecureValueError;
secureValueErrorTranslationFiles#34636dd8 type:SecureValueType file_hash:Vector<bytes> text:string = SecureValueError;
```

## Used by

### Accepted by 1

[`users.setSecureValueErrors`](../../method/users.setSecureValueErrors/README.md)

### Contained in 1

[`account.authorizationForm`](../../constructor/account.authorizationForm/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
