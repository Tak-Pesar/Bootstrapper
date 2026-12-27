[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / toggleUsername

# account.toggleUsername

Activate or deactivate a purchased fragment.com username associated to the currently logged-in user

```tl
account.toggleUsername#58d6b376 username:string active:Bool = Bool;
```

* ID : `#58d6b376`
* Schema : API , Layer 233
* Added : [Layer 148](../../layer/148/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.toggleUsername/](https://tl.liveproto.dev/method/account.toggleUsername/)
* Telegram docs : [core.telegram.org/method/account.toggleUsername](https://core.telegram.org/method/account.toggleUsername)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `username` | `string` | Required | Username |
| `active` | [`Bool`](../../type/Bool/README.md) | Required | Whether to activate or deactivate it |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `USERNAMES_ACTIVE_TOO_MUCH` | The maximum number of active usernames was reached |
| 400 | `USERNAME_INVALID` | The provided username is not valid |
| 400 | `USERNAME_NOT_MODIFIED` | The username was not modified |

## Related

[`account.checkUsername`](../../method/account.checkUsername/README.md) , [`account.reorderUsernames`](../../method/account.reorderUsernames/README.md) , [`account.updateUsername`](../../method/account.updateUsername/README.md)

## Layer history

* [Layer 148](../../layer/148/README.md) : Added
