[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / checkUsername

# account.checkUsername

Validates a username and checks availability

```tl
account.checkUsername#2714d86c username:string = Bool;
```

* ID : `#2714d86c`
* Schema : API , Layer 233
* Added : [Layer 18](../../layer/18/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.checkUsername/](https://tl.liveproto.dev/method/account.checkUsername/)
* Telegram docs : [core.telegram.org/method/account.checkUsername](https://core.telegram.org/method/account.checkUsername)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `username` | `string` | Required | usernameAccepted characters: A-z (case-insensitive), 0-9 and underscores.Length: 5-32 characters |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `USERNAME_INVALID` | The provided username is not valid |
| 400 | `USERNAME_OCCUPIED` | The provided username is already occupied |
| 400 | `USERNAME_PURCHASE_AVAILABLE` | The specified username can be purchased on https://fragment.com |

## Related

[`account.reorderUsernames`](../../method/account.reorderUsernames/README.md) , [`account.toggleUsername`](../../method/account.toggleUsername/README.md) , [`account.updateUsername`](../../method/account.updateUsername/README.md)

## Layer history

* [Layer 18](../../layer/18/README.md) : Added
