[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / password

# account.password

Configuration for two-factor authorization

```tl
account.password#957b50fb flags:# has_recovery:flags.0?true has_secure_values:flags.1?true has_password:flags.2?true current_algo:flags.2?PasswordKdfAlgo srp_B:flags.2?bytes srp_id:flags.2?long hint:flags.3?string email_unconfirmed_pattern:flags.4?string new_algo:PasswordKdfAlgo new_secure_algo:SecurePasswordKdfAlgo secure_random:bytes pending_reset_date:flags.5?int login_email_pattern:flags.6?string = account.Password;
```

* ID : `#957b50fb`
* Schema : API , Layer 233
* Added : [Layer 25](../../layer/25/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.password/](https://tl.liveproto.dev/constructor/account.password/)
* Telegram docs : [core.telegram.org/constructor/account.password](https://core.telegram.org/constructor/account.password)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `has_recovery` | `true` | Flag `flags.0` | Whether the user has a recovery method configured |
| `has_secure_values` | `true` | Flag `flags.1` | Whether telegram passport is enabled |
| `has_password` | `true` | Flag `flags.2` | Whether the user has a password |
| `current_algo` | [`PasswordKdfAlgo`](../../type/PasswordKdfAlgo/README.md) | Optional `flags.2` | The KDF algorithm for SRP two-factor authentication of the current password |
| `srp_B` | `bytes` | Optional `flags.2` | Srp B param for SRP authorization |
| `srp_id` | `long` | Optional `flags.2` | Srp ID param for SRP authorization |
| `hint` | `string` | Optional `flags.3` | Text hint for the password |
| `email_unconfirmed_pattern` | `string` | Optional `flags.4` | A password recovery email with the specified pattern is still awaiting verification |
| `new_algo` | [`PasswordKdfAlgo`](../../type/PasswordKdfAlgo/README.md) | Required | The KDF algorithm for SRP two-factor authentication to use when creating new passwords |
| `new_secure_algo` | [`SecurePasswordKdfAlgo`](../../type/SecurePasswordKdfAlgo/README.md) | Required | The KDF algorithm for telegram passport |
| `secure_random` | `bytes` | Required | Secure random string |
| `pending_reset_date` | `int` | Optional `flags.5` | The 2FA password will be automatically removed at this date, unless the user cancels the operation |
| `login_email_pattern` | `string` | Optional `flags.6` | A verified login email with the specified pattern is configured |

## Type

[`account.Password`](../../type/account.Password/README.md)

## Related

[`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`account.tmpPassword`](../../constructor/account.tmpPassword/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) , [`account.resetPasswordOk`](../../constructor/account.resetPasswordOk/README.md) , [`account.resetPasswordFailedWait`](../../constructor/account.resetPasswordFailedWait/README.md) , [`account.resetPasswordRequestedWait`](../../constructor/account.resetPasswordRequestedWait/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 131](../../layer/131/README.md) : Changed
* [Layer 84](../../layer/84/README.md) : Changed
* [Layer 83](../../layer/83/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Changed
* [Layer 25](../../layer/25/README.md) : Added
