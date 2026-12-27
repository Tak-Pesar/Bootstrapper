[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / addUsername

# bots.addUsername

```tl
bots.addUsername#3501c08a bot:InputUser username:string = Bool;
```

* ID : `#3501c08a`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.addUsername/](https://tl.liveproto.dev/method/bots.addUsername/)
* Telegram docs : [core.telegram.org/method/bots.addUsername](https://core.telegram.org/method/bots.addUsername)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required |  |
| `username` | `string` | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`bots.checkUsername`](../../method/bots.checkUsername/README.md) , [`bots.removeUsername`](../../method/bots.removeUsername/README.md) , [`bots.reorderUsernames`](../../method/bots.reorderUsernames/README.md) , [`bots.toggleUsername`](../../method/bots.toggleUsername/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
