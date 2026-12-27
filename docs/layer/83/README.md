[Overview](../../README.md) / [Layers](../../layers.md) / Layer 83

# Layer 83

Compared with layer 82

* Date : 2018-08-04
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/550c159ca8ee1c39bdb3d86f706357b4e4c2fb12/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 82](../../layer/82/README.md)
* Next : [Layer 84](../../layer/84/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/83/](https://tl.liveproto.dev/layer/83/)

## Methods `+1 ~1`

### Added 1

```diff
+ messages.clearAllDrafts#7e58ee9c = Bool;
```

[`messages.clearAllDrafts`](../../method/messages.clearAllDrafts/README.md)

### Changed 1

```diff
- help.getAppUpdate#ae2de196 = help.AppUpdate;
+ help.getAppUpdate#522d5a7d source:string = help.AppUpdate;
```

[`help.getAppUpdate`](../../method/help.getAppUpdate/README.md)

## Constructors `+7 ~4 -1`

### Added 7

```diff
+ inputReportReasonCopyright#9b89f93a = ReportReason;
+ passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000#b6425eaa salt1:bytes salt2:bytes = PasswordKdfAlgo;
+ passwordKdfAlgoUnknown#d45ab096 = PasswordKdfAlgo;
+ securePasswordKdfAlgoPBKDF2HMACSHA512iter100000#bbf2dda0 salt:bytes = SecurePasswordKdfAlgo;
+ securePasswordKdfAlgoSHA512#86471d92 salt:bytes = SecurePasswordKdfAlgo;
+ securePasswordKdfAlgoUnknown#4a8537 = SecurePasswordKdfAlgo;
+ secureSecretSettings#1527bcac secure_algo:SecurePasswordKdfAlgo secure_secret:bytes secure_secret_id:long = SecureSecretSettings;
```

[`inputReportReasonCopyright`](../../constructor/inputReportReasonCopyright/README.md) , [`passwordKdfAlgoUnknown`](../../constructor/passwordKdfAlgoUnknown/README.md) , [`securePasswordKdfAlgoPBKDF2HMACSHA512iter100000`](../../constructor/securePasswordKdfAlgoPBKDF2HMACSHA512iter100000/README.md) , [`securePasswordKdfAlgoSHA512`](../../constructor/securePasswordKdfAlgoSHA512/README.md) , [`securePasswordKdfAlgoUnknown`](../../constructor/securePasswordKdfAlgoUnknown/README.md) , [`secureSecretSettings`](../../constructor/secureSecretSettings/README.md)

### Changed 4

```diff
- account.password#ca39b447 flags:# has_recovery:flags.0?true has_secure_values:flags.1?true current_salt:bytes new_salt:bytes new_secure_salt:bytes secure_random:bytes hint:string email_unconfirmed_pattern:string = account.Password;
+ account.password#68873ba5 flags:# has_recovery:flags.0?true has_secure_values:flags.1?true has_password:flags.2?true current_algo:flags.2?PasswordKdfAlgo hint:flags.3?string email_unconfirmed_pattern:flags.4?string new_algo:PasswordKdfAlgo new_secure_algo:SecurePasswordKdfAlgo secure_random:bytes = account.Password;
- account.passwordInputSettings#21ffa60d flags:# new_salt:flags.0?bytes new_password_hash:flags.0?bytes hint:flags.0?string email:flags.1?string new_secure_salt:flags.2?bytes new_secure_secret:flags.2?bytes new_secure_secret_id:flags.2?long = account.PasswordInputSettings;
+ account.passwordInputSettings#c23727c9 flags:# new_algo:flags.0?PasswordKdfAlgo new_password_hash:flags.0?bytes hint:flags.0?string email:flags.1?string new_secure_settings:flags.2?SecureSecretSettings = account.PasswordInputSettings;
- account.passwordSettings#7bd9c3f1 email:string secure_salt:bytes secure_secret:bytes secure_secret_id:long = account.PasswordSettings;
+ account.passwordSettings#9a5c33e5 flags:# email:flags.0?string secure_settings:flags.1?SecureSecretSettings = account.PasswordSettings;
- help.appUpdate#8987f311 id:int critical:Bool url:string text:string = help.AppUpdate;
+ help.appUpdate#1da7158f flags:# popup:flags.0?true id:int version:string text:string entities:Vector<MessageEntity> document:flags.1?Document url:flags.2?string = help.AppUpdate;
```

[`account.password`](../../constructor/account.password/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) , [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`help.appUpdate`](../../constructor/help.appUpdate/README.md)

### Removed 1

```diff
- account.noPassword#5ea182f6 new_salt:bytes new_secure_salt:bytes secure_random:bytes email_unconfirmed_pattern:string = account.Password;
```

## Types `+3`

### Added 3

[`PasswordKdfAlgo`](../../type/PasswordKdfAlgo/README.md) , [`SecurePasswordKdfAlgo`](../../type/SecurePasswordKdfAlgo/README.md) , [`SecureSecretSettings`](../../type/SecureSecretSettings/README.md)
