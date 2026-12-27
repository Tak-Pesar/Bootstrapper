[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / reorderUsernames

# account.reorderUsernames

Reorder usernames associated with the currently logged-in user

```tl
account.reorderUsernames#ef500eab order:Vector<string> = Bool;
```

* ID : `#ef500eab`
* Schema : API , Layer 233
* Added : [Layer 148](../../layer/148/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.reorderUsernames/](https://tl.liveproto.dev/method/account.reorderUsernames/)
* Telegram docs : [core.telegram.org/method/account.reorderUsernames](https://core.telegram.org/method/account.reorderUsernames)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `order` | `Vector<string>` | Required | The new order for active usernames. All active usernames must be specified |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ORDER_INVALID` | The specified username order is invalid |
| 400 | `USERNAME_NOT_MODIFIED` | The username was not modified |

## Related

[`account.checkUsername`](../../method/account.checkUsername/README.md) , [`account.toggleUsername`](../../method/account.toggleUsername/README.md) , [`account.updateUsername`](../../method/account.updateUsername/README.md)

## Layer history

* [Layer 148](../../layer/148/README.md) : Added
