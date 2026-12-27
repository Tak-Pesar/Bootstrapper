[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateProfile

# account.updateProfile

Updates user profile

```tl
account.updateProfile#78515775 flags:# first_name:flags.0?string last_name:flags.1?string about:flags.2?string = User;
```

* ID : `#78515775`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateProfile/](https://tl.liveproto.dev/method/account.updateProfile/)
* Telegram docs : [core.telegram.org/method/account.updateProfile](https://core.telegram.org/method/account.updateProfile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `first_name` | `string` | Optional `flags.0` | New user first name |
| `last_name` | `string` | Optional `flags.1` | New user last name |
| `about` | `string` | Optional `flags.2` | New bio |

## Result

[`User`](../../type/User/README.md)

Constructors that can be returned : [`userEmpty`](../../constructor/userEmpty/README.md) , [`user`](../../constructor/user/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ABOUT_TOO_LONG` | About string too long |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `FIRSTNAME_INVALID` | The first name is invalid |

## Related

[`account.reportProfilePhoto`](../../method/account.reportProfilePhoto/README.md) , [`account.setMainProfileTab`](../../method/account.setMainProfileTab/README.md) , [`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md)

## Layer history

* [Layer 49](../../layer/49/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
