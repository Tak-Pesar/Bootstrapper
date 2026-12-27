[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / passwordSettings

# account.passwordSettings

Private info associated to the password info (recovery email, telegram passport info &amp; so on)

```tl
account.passwordSettings#9a5c33e5 flags:# email:flags.0?string secure_settings:flags.1?SecureSecretSettings = account.PasswordSettings;
```

* ID : `#9a5c33e5`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.passwordSettings/](https://tl.liveproto.dev/constructor/account.passwordSettings/)
* Telegram docs : [core.telegram.org/constructor/account.passwordSettings](https://core.telegram.org/constructor/account.passwordSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `email` | `string` | Optional `flags.0` | 2FA Recovery email |
| `secure_settings` | [`SecureSecretSettings`](../../type/SecureSecretSettings/README.md) | Optional `flags.1` | Telegram passport settings |

## Type

[`account.PasswordSettings`](../../type/account.PasswordSettings/README.md)

## Related

[`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) , [`account.password`](../../constructor/account.password/README.md) , [`account.contentSettings`](../../constructor/account.contentSettings/README.md) , [`account.tmpPassword`](../../constructor/account.tmpPassword/README.md) , [`account.autoDownloadSettings`](../../constructor/account.autoDownloadSettings/README.md) , [`account.autoSaveSettings`](../../constructor/account.autoSaveSettings/README.md) , [`account.resetPasswordOk`](../../constructor/account.resetPasswordOk/README.md) , [`account.webBrowserSettings`](../../constructor/account.webBrowserSettings/README.md)

## Layer history

* [Layer 83](../../layer/83/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Added
