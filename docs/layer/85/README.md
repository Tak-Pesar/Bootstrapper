[Overview](../../README.md) / [Layers](../../layers.md) / Layer 85

# Layer 85

Compared with layer 84

* Date : 2018-08-20
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ee16070abe19ee904594871e55053ef84841f912/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 84](../../layer/84/README.md)
* Next : [Layer 86](../../layer/86/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/85/](https://tl.liveproto.dev/layer/85/)

## Methods `+1 ~3`

### Added 1

```diff
+ help.getPassportConfig#c661ad08 hash:int = help.PassportConfig;
```

[`help.getPassportConfig`](../../method/help.getPassportConfig/README.md)

### Changed 3

```diff
- langpack.getLangPack#9ab5c58e lang_code:string = LangPackDifference;
+ langpack.getLangPack#f2f2330a lang_pack:string lang_code:string = LangPackDifference;
- langpack.getLanguages#800fd57d = Vector<LangPackLanguage>;
+ langpack.getLanguages#42c6978f lang_pack:string = Vector<LangPackLanguage>;
- langpack.getStrings#2e1ee318 lang_code:string keys:Vector<string> = Vector<LangPackString>;
+ langpack.getStrings#efea3803 lang_pack:string lang_code:string keys:Vector<string> = Vector<LangPackString>;
```

[`langpack.getLangPack`](../../method/langpack.getLangPack/README.md) , [`langpack.getLanguages`](../../method/langpack.getLanguages/README.md) , [`langpack.getStrings`](../../method/langpack.getStrings/README.md)

## Constructors `+7 ~10`

### Added 7

```diff
+ help.passportConfig#a098d6af hash:int countries_langs:DataJSON = help.PassportConfig;
+ help.passportConfigNotModified#bfb9f457 = help.PassportConfig;
+ secureRequiredType#829d99da flags:# native_names:flags.0?true selfie_required:flags.1?true translation_required:flags.2?true type:SecureValueType = SecureRequiredType;
+ secureRequiredTypeOneOf#27477b4 types:Vector<SecureRequiredType> = SecureRequiredType;
+ secureValueError#869d758f type:SecureValueType hash:bytes text:string = SecureValueError;
+ secureValueErrorTranslationFile#a1144770 type:SecureValueType file_hash:bytes text:string = SecureValueError;
+ secureValueErrorTranslationFiles#34636dd8 type:SecureValueType file_hash:Vector<bytes> text:string = SecureValueError;
```

[`help.passportConfig`](../../constructor/help.passportConfig/README.md) , [`help.passportConfigNotModified`](../../constructor/help.passportConfigNotModified/README.md) , [`secureRequiredType`](../../constructor/secureRequiredType/README.md) , [`secureRequiredTypeOneOf`](../../constructor/secureRequiredTypeOneOf/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md)

### Changed 10

```diff
- account.authorizationForm#cb976d53 flags:# selfie_required:flags.1?true required_types:Vector<SecureValueType> values:Vector<SecureValue> errors:Vector<SecureValueError> users:Vector<User> privacy_policy_url:flags.0?string = account.AuthorizationForm;
+ account.authorizationForm#ad2e1cd8 flags:# required_types:Vector<SecureRequiredType> values:Vector<SecureValue> errors:Vector<SecureValueError> users:Vector<User> privacy_policy_url:flags.0?string = account.AuthorizationForm;
- document#87232bc7 id:long access_hash:long date:int mime_type:string size:int thumb:PhotoSize dc_id:int version:int attributes:Vector<DocumentAttribute> = Document;
+ document#ca84c039 id:long access_hash:long file_reference:bytes date:int mime_type:string size:int thumb:PhotoSize dc_id:int version:int attributes:Vector<DocumentAttribute> = Document;
- fileLocation#53d69076 dc_id:int volume_id:long local_id:int secret:long = FileLocation;
+ fileLocation#91d11eb dc_id:int volume_id:long local_id:int secret:long file_reference:bytes = FileLocation;
- inputDocument#18798952 id:long access_hash:long = InputDocument;
+ inputDocument#1abfb575 id:long access_hash:long file_reference:bytes = InputDocument;
- inputDocumentFileLocation#430f0724 id:long access_hash:long version:int = InputFileLocation;
+ inputDocumentFileLocation#a9b915b0 id:long access_hash:long version:int file_reference:bytes = InputFileLocation;
- inputFileLocation#14637196 volume_id:long local_id:int secret:long = InputFileLocation;
+ inputFileLocation#dfdaabe1 volume_id:long local_id:int secret:long file_reference:bytes = InputFileLocation;
- inputPhoto#fb95c6c4 id:long access_hash:long = InputPhoto;
+ inputPhoto#3bb3b94a id:long access_hash:long file_reference:bytes = InputPhoto;
- inputSecureValue#67872e8 flags:# type:SecureValueType data:flags.0?SecureData front_side:flags.1?InputSecureFile reverse_side:flags.2?InputSecureFile selfie:flags.3?InputSecureFile files:flags.4?Vector<InputSecureFile> plain_data:flags.5?SecurePlainData = InputSecureValue;
+ inputSecureValue#db21d0a7 flags:# type:SecureValueType data:flags.0?SecureData front_side:flags.1?InputSecureFile reverse_side:flags.2?InputSecureFile selfie:flags.3?InputSecureFile translation:flags.6?Vector<InputSecureFile> files:flags.4?Vector<InputSecureFile> plain_data:flags.5?SecurePlainData = InputSecureValue;
- photo#9288dd29 flags:# has_stickers:flags.0?true id:long access_hash:long date:int sizes:Vector<PhotoSize> = Photo;
+ photo#9c477dd8 flags:# has_stickers:flags.0?true id:long access_hash:long file_reference:bytes date:int sizes:Vector<PhotoSize> = Photo;
- secureValue#b4b4b699 flags:# type:SecureValueType data:flags.0?SecureData front_side:flags.1?SecureFile reverse_side:flags.2?SecureFile selfie:flags.3?SecureFile files:flags.4?Vector<SecureFile> plain_data:flags.5?SecurePlainData hash:bytes = SecureValue;
+ secureValue#187fa0ca flags:# type:SecureValueType data:flags.0?SecureData front_side:flags.1?SecureFile reverse_side:flags.2?SecureFile selfie:flags.3?SecureFile translation:flags.6?Vector<SecureFile> files:flags.4?Vector<SecureFile> plain_data:flags.5?SecurePlainData hash:bytes = SecureValue;
```

[`account.authorizationForm`](../../constructor/account.authorizationForm/README.md) , [`document`](../../constructor/document/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md) , [`inputSecureValue`](../../constructor/inputSecureValue/README.md) , [`photo`](../../constructor/photo/README.md) , [`secureValue`](../../constructor/secureValue/README.md)

## Types `+2`

### Added 2

[`help.PassportConfig`](../../type/help.PassportConfig/README.md) , [`SecureRequiredType`](../../type/SecureRequiredType/README.md)
