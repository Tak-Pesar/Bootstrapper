[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getPasswordSettings

# account.getPasswordSettings

Get private info associated to the password info (recovery email, telegram passport info &amp; so on)

```tl
account.getPasswordSettings#9cd4eaf9 password:InputCheckPasswordSRP = account.PasswordSettings;
```

* ID : `#9cd4eaf9`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getPasswordSettings/](https://tl.liveproto.dev/method/account.getPasswordSettings/)
* Telegram docs : [core.telegram.org/method/account.getPasswordSettings](https://core.telegram.org/method/account.getPasswordSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `password` | [`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md) | Required | The password (see SRP) |

## Result

[`account.PasswordSettings`](../../type/account.PasswordSettings/README.md)

Constructors that can be returned : [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PASSWORD_HASH_INVALID` | The provided password hash is invalid |

## Related

[`account.updatePasswordSettings`](../../method/account.updatePasswordSettings/README.md) , [`account.getPassword`](../../method/account.getPassword/README.md) , [`account.getContentSettings`](../../method/account.getContentSettings/README.md) , [`account.getNotifySettings`](../../method/account.getNotifySettings/README.md) , [`account.getTmpPassword`](../../method/account.getTmpPassword/README.md) , [`account.getAutoDownloadSettings`](../../method/account.getAutoDownloadSettings/README.md) , [`account.getAutoSaveSettings`](../../method/account.getAutoSaveSettings/README.md) , [`account.getGlobalPrivacySettings`](../../method/account.getGlobalPrivacySettings/README.md)

## Layer history

* [Layer 84](../../layer/84/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Added
