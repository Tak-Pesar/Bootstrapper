[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / toggleUsername

# bots.toggleUsername

Activate or deactivate a purchased fragment.com username associated to a bot we own

```tl
bots.toggleUsername#53ca973 bot:InputUser username:string active:Bool = Bool;
```

* ID : `#053ca973`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.toggleUsername/](https://tl.liveproto.dev/method/bots.toggleUsername/)
* Telegram docs : [core.telegram.org/method/bots.toggleUsername](https://core.telegram.org/method/bots.toggleUsername)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot |
| `username` | `string` | Required | Username |
| `active` | [`Bool`](../../type/Bool/README.md) | Required | Whether to activate or deactivate it |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `USERNAME_NOT_MODIFIED` | The username was not modified |

## Related

[`bots.addUsername`](../../method/bots.addUsername/README.md) , [`bots.checkUsername`](../../method/bots.checkUsername/README.md) , [`bots.removeUsername`](../../method/bots.removeUsername/README.md) , [`bots.reorderUsernames`](../../method/bots.reorderUsernames/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
