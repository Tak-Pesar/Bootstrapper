[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updatePasswordSettings

# account.updatePasswordSettings

Set a new 2FA password

```tl
account.updatePasswordSettings#a59b102f password:InputCheckPasswordSRP new_settings:account.PasswordInputSettings = Bool;
```

* ID : `#a59b102f`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updatePasswordSettings/](https://tl.liveproto.dev/method/account.updatePasswordSettings/)
* Telegram docs : [core.telegram.org/method/account.updatePasswordSettings](https://core.telegram.org/method/account.updatePasswordSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `password` | [`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md) | Required | The old password (see SRP) |
| `new_settings` | [`account.PasswordInputSettings`](../../type/account.PasswordInputSettings/README.md) | Required | The new password (see SRP) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `EMAIL_INVALID` | The specified email is invalid |
| 400 | `EMAIL_UNCONFIRMED` | Email unconfirmed |
| 400 | `EMAIL_UNCONFIRMED_%d` | The provided email isn't confirmed, %d is the length of the verification code that was just sent to the email: use [account.verifyEmail](../../method/account.verifyEmail/README.md) to enter the received verification code and enable the recovery email |
| 400 | `NEW_SALT_INVALID` | The new salt is invalid |
| 400 | `NEW_SETTINGS_EMPTY` | No password is set on the current account, and no new password was specified in new\_settings |
| 400 | `NEW_SETTINGS_INVALID` | The new password settings are invalid |
| 400 | `PASSWORD_HASH_INVALID` | The provided password hash is invalid |
| 400 | `SRP_ID_INVALID` | Invalid SRP ID provided |
| 400 | `SRP_PASSWORD_CHANGED` | Password has changed |

## Related

[`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.updateNotifySettings`](../../method/account.updateNotifySettings/README.md) , [`account.updateWebBrowserSettings`](../../method/account.updateWebBrowserSettings/README.md) , [`account.getPassword`](../../method/account.getPassword/README.md) , [`account.resetPassword`](../../method/account.resetPassword/README.md) , [`account.cancelPasswordEmail`](../../method/account.cancelPasswordEmail/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.confirmPasswordEmail`](../../method/account.confirmPasswordEmail/README.md)

## Layer history

* [Layer 84](../../layer/84/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Added
