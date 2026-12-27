[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / passwordInputSettings

# account.passwordInputSettings

Settings for setting up a new password

```tl
account.passwordInputSettings#c23727c9 flags:# new_algo:flags.0?PasswordKdfAlgo new_password_hash:flags.0?bytes hint:flags.0?string email:flags.1?string new_secure_settings:flags.2?SecureSecretSettings = account.PasswordInputSettings;
```

* ID : `#c23727c9`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.passwordInputSettings/](https://tl.liveproto.dev/constructor/account.passwordInputSettings/)
* Telegram docs : [core.telegram.org/constructor/account.passwordInputSettings](https://core.telegram.org/constructor/account.passwordInputSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `new_algo` | [`PasswordKdfAlgo`](../../type/PasswordKdfAlgo/README.md) | Optional `flags.0` | The SRP algorithm to use |
| `new_password_hash` | `bytes` | Optional `flags.0` | The computed password hash |
| `hint` | `string` | Optional `flags.0` | Text hint for the password |
| `email` | `string` | Optional `flags.1` | Password recovery email |
| `new_secure_settings` | [`SecureSecretSettings`](../../type/SecureSecretSettings/README.md) | Optional `flags.2` | Telegram passport settings |

## Type

[`account.PasswordInputSettings`](../../type/account.PasswordInputSettings/README.md)

## Related

[`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`account.password`](../../constructor/account.password/README.md) , [`account.contentSettings`](../../constructor/account.contentSettings/README.md) , [`account.tmpPassword`](../../constructor/account.tmpPassword/README.md) , [`account.autoDownloadSettings`](../../constructor/account.autoDownloadSettings/README.md) , [`account.autoSaveSettings`](../../constructor/account.autoSaveSettings/README.md) , [`account.resetPasswordOk`](../../constructor/account.resetPasswordOk/README.md) , [`account.webBrowserSettings`](../../constructor/account.webBrowserSettings/README.md)

## Layer history

* [Layer 83](../../layer/83/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Changed
* [Layer 46](../../layer/46/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Added
