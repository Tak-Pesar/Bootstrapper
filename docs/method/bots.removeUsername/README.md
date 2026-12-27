[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / removeUsername

# bots.removeUsername

```tl
bots.removeUsername#c704147d bot:InputUser username:string = Bool;
```

* ID : `#c704147d`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.removeUsername/](https://tl.liveproto.dev/method/bots.removeUsername/)
* Telegram docs : [core.telegram.org/method/bots.removeUsername](https://core.telegram.org/method/bots.removeUsername)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required |  |
| `username` | `string` | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`bots.addUsername`](../../method/bots.addUsername/README.md) , [`bots.checkUsername`](../../method/bots.checkUsername/README.md) , [`bots.reorderUsernames`](../../method/bots.reorderUsernames/README.md) , [`bots.toggleUsername`](../../method/bots.toggleUsername/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
