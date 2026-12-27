[Overview](../../README.md) / [Layers](../../layers.md) / Layer 80

# Layer 80

Compared with layer 79

* Date : 2018-06-03
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ab5f35e9529ef7bdb517bbb81b23bf0446b5795e/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 79](../../layer/79/README.md)
* Next : [Layer 81](../../layer/81/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/80/](https://tl.liveproto.dev/layer/80/)

## Methods `+14 -1`

### Added 14

```diff
+ account.acceptAuthorization#e7027c94 bot_id:int scope:string public_key:string value_hashes:Vector<SecureValueHash> credentials:SecureCredentialsEncrypted = Bool;
+ account.deleteSecureValue#b880bc4b types:Vector<SecureValueType> = Bool;
+ account.getAllSecureValues#b288bc7d = Vector<SecureValue>;
+ account.getAuthorizationForm#b86ba8e1 bot_id:int scope:string public_key:string = account.AuthorizationForm;
+ account.getSecureValue#73665bc2 types:Vector<SecureValueType> = Vector<SecureValue>;
+ account.saveSecureValue#899fe31d value:InputSecureValue secure_secret_id:long = SecureValue;
+ account.sendVerifyEmailCode#7011509f email:string = account.SentEmailCode;
+ account.sendVerifyPhoneCode#823380b4 flags:# allow_flashcall:flags.0?true phone_number:string current_number:flags.0?Bool = auth.SentCode;
+ account.verifyEmail#ecba39db email:string code:string = Bool;
+ account.verifyPhone#4dd3a7f6 phone_number:string phone_code_hash:string phone_code:string = Bool;
+ help.acceptTermsOfService#ee72f79a id:DataJSON = Bool;
+ help.getDeepLinkInfo#3fedc75f path:string = help.DeepLinkInfo;
+ help.getTermsOfServiceUpdate#2ca51fd1 = help.TermsOfServiceUpdate;
+ users.setSecureValueErrors#90c894b5 id:InputUser errors:Vector<SecureValueError> = Bool;
```

[`account.acceptAuthorization`](../../method/account.acceptAuthorization/README.md) , [`account.deleteSecureValue`](../../method/account.deleteSecureValue/README.md) , [`account.getAllSecureValues`](../../method/account.getAllSecureValues/README.md) , [`account.getAuthorizationForm`](../../method/account.getAuthorizationForm/README.md) , [`account.getSecureValue`](../../method/account.getSecureValue/README.md) , [`account.saveSecureValue`](../../method/account.saveSecureValue/README.md) , [`account.sendVerifyEmailCode`](../../method/account.sendVerifyEmailCode/README.md) , [`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md) , [`account.verifyEmail`](../../method/account.verifyEmail/README.md) , [`account.verifyPhone`](../../method/account.verifyPhone/README.md) , [`help.acceptTermsOfService`](../../method/help.acceptTermsOfService/README.md) , [`help.getDeepLinkInfo`](../../method/help.getDeepLinkInfo/README.md) , [`help.getTermsOfServiceUpdate`](../../method/help.getTermsOfServiceUpdate/README.md) , [`users.setSecureValueErrors`](../../method/users.setSecureValueErrors/README.md)

### Removed 1

```diff
- help.getTermsOfService#8e59b7e7 country_iso2:string = help.TermsOfService;
```

## Constructors `+34 ~6`

### Added 34

```diff
+ account.authorizationForm#cb976d53 flags:# selfie_required:flags.1?true required_types:Vector<SecureValueType> values:Vector<SecureValue> errors:Vector<SecureValueError> users:Vector<User> privacy_policy_url:flags.0?string = account.AuthorizationForm;
+ account.sentEmailCode#811f854f email_pattern:string length:int = account.SentEmailCode;
+ help.deepLinkInfo#6a4ee832 flags:# update_app:flags.0?true message:string entities:flags.1?Vector<MessageEntity> = help.DeepLinkInfo;
+ help.deepLinkInfoEmpty#66afa166 = help.DeepLinkInfo;
+ help.termsOfServiceUpdate#28ecf961 expires:int terms_of_service:help.TermsOfService = help.TermsOfServiceUpdate;
+ help.termsOfServiceUpdateEmpty#e3309f7f expires:int = help.TermsOfServiceUpdate;
+ inputSecureFile#5367e5be id:long access_hash:long = InputSecureFile;
+ inputSecureFileLocation#cbc7ee28 id:long access_hash:long = InputFileLocation;
+ inputSecureFileUploaded#3334b0f0 id:long parts:int md5_checksum:string file_hash:bytes secret:bytes = InputSecureFile;
+ inputSecureValue#c0da30f0 flags:# type:SecureValueType data:flags.0?SecureData files:flags.1?Vector<InputSecureFile> plain_data:flags.2?SecurePlainData selfie:flags.3?InputSecureFile = InputSecureValue;
+ messageActionSecureValuesSent#d95c6154 types:Vector<SecureValueType> = MessageAction;
+ messageActionSecureValuesSentMe#1b287353 values:Vector<SecureValue> credentials:SecureCredentialsEncrypted = MessageAction;
+ secureCredentialsEncrypted#33f0ea47 data:bytes hash:bytes secret:bytes = SecureCredentialsEncrypted;
+ secureData#8aeabec3 data:bytes data_hash:bytes secret:bytes = SecureData;
+ secureFile#e0277a62 id:long access_hash:long size:int dc_id:int date:int file_hash:bytes secret:bytes = SecureFile;
+ secureFileEmpty#64199744 = SecureFile;
+ securePlainEmail#21ec5a5f email:string = SecurePlainData;
+ securePlainPhone#7d6099dd phone:string = SecurePlainData;
+ secureValue#ec4134c8 flags:# type:SecureValueType data:flags.0?SecureData files:flags.1?Vector<SecureFile> plain_data:flags.2?SecurePlainData selfie:flags.3?SecureFile hash:bytes = SecureValue;
+ secureValueErrorData#e8a40bd9 type:SecureValueType data_hash:bytes field:string text:string = SecureValueError;
+ secureValueErrorFile#7a700873 type:SecureValueType file_hash:bytes text:string = SecureValueError;
+ secureValueErrorFiles#666220e9 type:SecureValueType file_hash:Vector<bytes> text:string = SecureValueError;
+ secureValueErrorSelfie#e537ced6 type:SecureValueType file_hash:bytes text:string = SecureValueError;
+ secureValueHash#ed1ecdb0 type:SecureValueType hash:bytes = SecureValueHash;
+ secureValueTypeAddress#cbe31e26 = SecureValueType;
+ secureValueTypeBankStatement#89137c0d = SecureValueType;
+ secureValueTypeDriverLicense#6e425c4 = SecureValueType;
+ secureValueTypeEmail#8e3ca7ee = SecureValueType;
+ secureValueTypeIdentityCard#a0d0744b = SecureValueType;
+ secureValueTypePassport#3dac6a00 = SecureValueType;
+ secureValueTypePersonalDetails#9d2a81e3 = SecureValueType;
+ secureValueTypePhone#b320aadb = SecureValueType;
+ secureValueTypeRentalAgreement#8b883488 = SecureValueType;
+ secureValueTypeUtilityBill#fc36954e = SecureValueType;
```

[`account.authorizationForm`](../../constructor/account.authorizationForm/README.md) , [`account.sentEmailCode`](../../constructor/account.sentEmailCode/README.md) , [`help.deepLinkInfo`](../../constructor/help.deepLinkInfo/README.md) , [`help.deepLinkInfoEmpty`](../../constructor/help.deepLinkInfoEmpty/README.md) , [`help.termsOfServiceUpdate`](../../constructor/help.termsOfServiceUpdate/README.md) , [`help.termsOfServiceUpdateEmpty`](../../constructor/help.termsOfServiceUpdateEmpty/README.md) , [`inputSecureFile`](../../constructor/inputSecureFile/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputSecureFileUploaded`](../../constructor/inputSecureFileUploaded/README.md) , [`inputSecureValue`](../../constructor/inputSecureValue/README.md) , [`messageActionSecureValuesSent`](../../constructor/messageActionSecureValuesSent/README.md) , [`messageActionSecureValuesSentMe`](../../constructor/messageActionSecureValuesSentMe/README.md) , [`secureCredentialsEncrypted`](../../constructor/secureCredentialsEncrypted/README.md) , [`secureData`](../../constructor/secureData/README.md) , [`secureFile`](../../constructor/secureFile/README.md) , [`secureFileEmpty`](../../constructor/secureFileEmpty/README.md) , [`securePlainEmail`](../../constructor/securePlainEmail/README.md) , [`securePlainPhone`](../../constructor/securePlainPhone/README.md) , [`secureValue`](../../constructor/secureValue/README.md) , [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueHash`](../../constructor/secureValueHash/README.md) , [`secureValueTypeAddress`](../../constructor/secureValueTypeAddress/README.md) , [`secureValueTypeBankStatement`](../../constructor/secureValueTypeBankStatement/README.md) , [`secureValueTypeDriverLicense`](../../constructor/secureValueTypeDriverLicense/README.md) , [`secureValueTypeEmail`](../../constructor/secureValueTypeEmail/README.md) , [`secureValueTypeIdentityCard`](../../constructor/secureValueTypeIdentityCard/README.md) , [`secureValueTypePassport`](../../constructor/secureValueTypePassport/README.md) , [`secureValueTypePersonalDetails`](../../constructor/secureValueTypePersonalDetails/README.md) , [`secureValueTypePhone`](../../constructor/secureValueTypePhone/README.md) , [`secureValueTypeRentalAgreement`](../../constructor/secureValueTypeRentalAgreement/README.md) , [`secureValueTypeUtilityBill`](../../constructor/secureValueTypeUtilityBill/README.md)

### Changed 6

```diff
- account.noPassword#96dabc18 new_salt:bytes email_unconfirmed_pattern:string = account.Password;
+ account.noPassword#5ea182f6 new_salt:bytes new_secure_salt:bytes secure_random:bytes email_unconfirmed_pattern:string = account.Password;
- account.password#7c18141c current_salt:bytes new_salt:bytes hint:string has_recovery:Bool email_unconfirmed_pattern:string = account.Password;
+ account.password#ca39b447 flags:# has_recovery:flags.0?true has_secure_values:flags.1?true current_salt:bytes new_salt:bytes new_secure_salt:bytes secure_random:bytes hint:string email_unconfirmed_pattern:string = account.Password;
- account.passwordInputSettings#86916deb flags:# new_salt:flags.0?bytes new_password_hash:flags.0?bytes hint:flags.0?string email:flags.1?string = account.PasswordInputSettings;
+ account.passwordInputSettings#21ffa60d flags:# new_salt:flags.0?bytes new_password_hash:flags.0?bytes hint:flags.0?string email:flags.1?string new_secure_salt:flags.2?bytes new_secure_secret:flags.2?bytes new_secure_secret_id:flags.2?long = account.PasswordInputSettings;
- account.passwordSettings#b7b72ab3 email:string = account.PasswordSettings;
+ account.passwordSettings#7bd9c3f1 email:string secure_salt:bytes secure_secret:bytes secure_secret_id:long = account.PasswordSettings;
- auth.sentCode#5e002502 flags:# phone_registered:flags.0?true type:auth.SentCodeType phone_code_hash:string next_type:flags.1?auth.CodeType timeout:flags.2?int = auth.SentCode;
+ auth.sentCode#38faab5f flags:# phone_registered:flags.0?true type:auth.SentCodeType phone_code_hash:string next_type:flags.1?auth.CodeType timeout:flags.2?int terms_of_service:flags.3?help.TermsOfService = auth.SentCode;
- help.termsOfService#f1ee3e90 text:string = help.TermsOfService;
+ help.termsOfService#780a0310 flags:# popup:flags.0?true id:DataJSON text:string entities:Vector<MessageEntity> min_age_confirm:flags.1?int = help.TermsOfService;
```

[`account.password`](../../constructor/account.password/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) , [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`help.termsOfService`](../../constructor/help.termsOfService/README.md)

## Types `+14`

### Added 14

[`account.AuthorizationForm`](../../type/account.AuthorizationForm/README.md) , [`account.SentEmailCode`](../../type/account.SentEmailCode/README.md) , [`help.DeepLinkInfo`](../../type/help.DeepLinkInfo/README.md) , [`help.TermsOfServiceUpdate`](../../type/help.TermsOfServiceUpdate/README.md) , [`InputSecureFile`](../../type/InputSecureFile/README.md) , [`InputSecureValue`](../../type/InputSecureValue/README.md) , [`SecureCredentialsEncrypted`](../../type/SecureCredentialsEncrypted/README.md) , [`SecureData`](../../type/SecureData/README.md) , [`SecureFile`](../../type/SecureFile/README.md) , [`SecurePlainData`](../../type/SecurePlainData/README.md) , [`SecureValue`](../../type/SecureValue/README.md) , [`SecureValueError`](../../type/SecureValueError/README.md) , [`SecureValueHash`](../../type/SecureValueHash/README.md) , [`SecureValueType`](../../type/SecureValueType/README.md)
