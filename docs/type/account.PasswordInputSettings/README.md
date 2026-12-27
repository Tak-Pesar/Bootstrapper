[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / PasswordInputSettings

# account.PasswordInputSettings

Constructor for setting up a new 2FA SRP password

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.PasswordInputSettings/](https://tl.liveproto.dev/type/account.PasswordInputSettings/)
* Telegram docs : [core.telegram.org/type/account.PasswordInputSettings](https://core.telegram.org/type/account.PasswordInputSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) | `#c23727c9` | Settings for setting up a new password |

## Signature

```tl
account.passwordInputSettings#c23727c9 flags:# new_algo:flags.0?PasswordKdfAlgo new_password_hash:flags.0?bytes hint:flags.0?string email:flags.1?string new_secure_settings:flags.2?SecureSecretSettings = account.PasswordInputSettings;
```

## Used by

### Accepted by 2

[`account.updatePasswordSettings`](../../method/account.updatePasswordSettings/README.md) , [`auth.recoverPassword`](../../method/auth.recoverPassword/README.md)

## Layer history

* [Layer 27](../../layer/27/README.md) : Added
