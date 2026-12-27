[Overview](../../README.md) / [Layers](../../layers.md) / Layer 27

# Layer 27

Compared with layer 26

* Date : 2015-04-07
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/9ede565a005311f54f77eb1c63d72aa03527d22a/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 26](../../layer/26/README.md)
* Next : [Layer 28](../../layer/28/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/27/](https://tl.liveproto.dev/layer/27/)

Layer 26 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+6`

### Added 6

```diff
+ account.getPassword#548a30f5 = account.Password;
+ account.getPasswordSettings#bc8d11bb current_password_hash:bytes = account.PasswordSettings;
+ account.updatePasswordSettings#fa7c4b86 current_password_hash:bytes new_settings:account.PasswordInputSettings = Bool;
+ auth.checkPassword#a63011e password_hash:bytes = auth.Authorization;
+ auth.recoverPassword#4ea56e92 code:string = auth.Authorization;
+ auth.requestPasswordRecovery#d897bc66 = auth.PasswordRecovery;
```

[`account.getPassword`](../../method/account.getPassword/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.updatePasswordSettings`](../../method/account.updatePasswordSettings/README.md) , [`auth.checkPassword`](../../method/auth.checkPassword/README.md) , [`auth.recoverPassword`](../../method/auth.recoverPassword/README.md) , [`auth.requestPasswordRecovery`](../../method/auth.requestPasswordRecovery/README.md)

## Constructors `+5`

### Added 5

```diff
+ account.noPassword#96dabc18 new_salt:bytes email_unconfirmed_pattern:string = account.Password;
+ account.password#7c18141c current_salt:bytes new_salt:bytes hint:string has_recovery:Bool email_unconfirmed_pattern:string = account.Password;
+ account.passwordInputSettings#bcfc532c flags:# new_salt:flags.0?bytes new_password_hash:flags.0?bytes hint:flags.0?string email:flags.1?string = account.PasswordInputSettings;
+ account.passwordSettings#b7b72ab3 email:string = account.PasswordSettings;
+ auth.passwordRecovery#137948a5 email_pattern:string = auth.PasswordRecovery;
```

[`account.password`](../../constructor/account.password/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) , [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`auth.passwordRecovery`](../../constructor/auth.passwordRecovery/README.md)

## Types `+4`

### Added 4

[`account.Password`](../../type/account.Password/README.md) , [`account.PasswordInputSettings`](../../type/account.PasswordInputSettings/README.md) , [`account.PasswordSettings`](../../type/account.PasswordSettings/README.md) , [`auth.PasswordRecovery`](../../type/auth.PasswordRecovery/README.md)
