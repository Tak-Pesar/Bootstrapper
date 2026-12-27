[Overview](../../README.md) / [Layers](../../layers.md) / Layer 84

# Layer 84

Compared with layer 83

* Date : 2018-08-11
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/bdab4770409cfa6eb15380ecff0504dd7577105f/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 83](../../layer/83/README.md)
* Next : [Layer 85](../../layer/85/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/84/](https://tl.liveproto.dev/layer/84/)

## Methods `~4`

### Changed 4

```diff
- account.getPasswordSettings#bc8d11bb current_password_hash:bytes = account.PasswordSettings;
+ account.getPasswordSettings#9cd4eaf9 password:InputCheckPasswordSRP = account.PasswordSettings;
- account.getTmpPassword#4a82327e password_hash:bytes period:int = account.TmpPassword;
+ account.getTmpPassword#449e0b51 password:InputCheckPasswordSRP period:int = account.TmpPassword;
- account.updatePasswordSettings#fa7c4b86 current_password_hash:bytes new_settings:account.PasswordInputSettings = Bool;
+ account.updatePasswordSettings#a59b102f password:InputCheckPasswordSRP new_settings:account.PasswordInputSettings = Bool;
- auth.checkPassword#a63011e password_hash:bytes = auth.Authorization;
+ auth.checkPassword#d18b4d16 password:InputCheckPasswordSRP = auth.Authorization;
```

[`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.getTmpPassword`](../../method/account.getTmpPassword/README.md) , [`account.updatePasswordSettings`](../../method/account.updatePasswordSettings/README.md) , [`auth.checkPassword`](../../method/auth.checkPassword/README.md)

## Constructors `+3 ~1 -1`

### Added 3

```diff
+ inputCheckPasswordEmpty#9880f658 = InputCheckPasswordSRP;
+ inputCheckPasswordSRP#d27ff082 srp_id:long A:bytes M1:bytes = InputCheckPasswordSRP;
+ passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow#3a912d4a salt1:bytes salt2:bytes g:int p:bytes = PasswordKdfAlgo;
```

[`inputCheckPasswordEmpty`](../../constructor/inputCheckPasswordEmpty/README.md) , [`inputCheckPasswordSRP`](../../constructor/inputCheckPasswordSRP/README.md) , [`passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow`](../../constructor/passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow/README.md)

### Changed 1

```diff
- account.password#68873ba5 flags:# has_recovery:flags.0?true has_secure_values:flags.1?true has_password:flags.2?true current_algo:flags.2?PasswordKdfAlgo hint:flags.3?string email_unconfirmed_pattern:flags.4?string new_algo:PasswordKdfAlgo new_secure_algo:SecurePasswordKdfAlgo secure_random:bytes = account.Password;
+ account.password#ad2641f8 flags:# has_recovery:flags.0?true has_secure_values:flags.1?true has_password:flags.2?true current_algo:flags.2?PasswordKdfAlgo srp_B:flags.2?bytes srp_id:flags.2?long hint:flags.3?string email_unconfirmed_pattern:flags.4?string new_algo:PasswordKdfAlgo new_secure_algo:SecurePasswordKdfAlgo secure_random:bytes = account.Password;
```

[`account.password`](../../constructor/account.password/README.md)

### Removed 1

```diff
- passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000#b6425eaa salt1:bytes salt2:bytes = PasswordKdfAlgo;
```

## Types `+1`

### Added 1

[`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md)
