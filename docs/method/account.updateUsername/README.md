[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateUsername

# account.updateUsername

Changes username for the current user

```tl
account.updateUsername#3e0bdd7c username:string = User;
```

* ID : `#3e0bdd7c`
* Schema : API , Layer 233
* Added : [Layer 18](../../layer/18/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateUsername/](https://tl.liveproto.dev/method/account.updateUsername/)
* Telegram docs : [core.telegram.org/method/account.updateUsername](https://core.telegram.org/method/account.updateUsername)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `username` | `string` | Required | username or empty string if username is to be removedAccepted characters: a-z (case-insensitive), 0-9 and underscores.Length: 5-32 characters |

## Result

[`User`](../../type/User/README.md)

Constructors that can be returned : [`userEmpty`](../../constructor/userEmpty/README.md) , [`user`](../../constructor/user/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `USERNAME_INVALID` | The provided username is not valid |
| 400 | `USERNAME_NOT_MODIFIED` | The username was not modified |
| 400 | `USERNAME_OCCUPIED` | The provided username is already occupied |
| 400 | `USERNAME_PURCHASE_AVAILABLE` | The specified username can be purchased on https://fragment.com |

## Related

[`account.checkUsername`](../../method/account.checkUsername/README.md) , [`account.reorderUsernames`](../../method/account.reorderUsernames/README.md) , [`account.toggleUsername`](../../method/account.toggleUsername/README.md)

## Layer history

* [Layer 18](../../layer/18/README.md) : Added
