[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / PasswordSettings

# account.PasswordSettings

Private info associated to the password info (recovery email, telegram passport info &amp; so on)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.PasswordSettings/](https://tl.liveproto.dev/type/account.PasswordSettings/)
* Telegram docs : [core.telegram.org/type/account.PasswordSettings](https://core.telegram.org/type/account.PasswordSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) | `#9a5c33e5` | Private info associated to the password info (recovery email, telegram passport info &amp; so on) |

## Signature

```tl
account.passwordSettings#9a5c33e5 flags:# email:flags.0?string secure_settings:flags.1?SecureSecretSettings = account.PasswordSettings;
```

## Used by

### Returned by 1

[`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md)

## Layer history

* [Layer 27](../../layer/27/README.md) : Added
