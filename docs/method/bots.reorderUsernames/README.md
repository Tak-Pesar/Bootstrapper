[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / reorderUsernames

# bots.reorderUsernames

Reorder usernames associated to a bot we own

```tl
bots.reorderUsernames#9709b1c2 bot:InputUser order:Vector<string> = Bool;
```

* ID : `#9709b1c2`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.reorderUsernames/](https://tl.liveproto.dev/method/bots.reorderUsernames/)
* Telegram docs : [core.telegram.org/method/bots.reorderUsernames](https://core.telegram.org/method/bots.reorderUsernames)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot |
| `order` | `Vector<string>` | Required | The new order for active usernames. All active usernames must be specified |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `USERNAME_NOT_MODIFIED` | The username was not modified |

## Related

[`bots.addUsername`](../../method/bots.addUsername/README.md) , [`bots.checkUsername`](../../method/bots.checkUsername/README.md) , [`bots.removeUsername`](../../method/bots.removeUsername/README.md) , [`bots.toggleUsername`](../../method/bots.toggleUsername/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
