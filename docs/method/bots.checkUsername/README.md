[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / checkUsername

# bots.checkUsername

Check whether a username is available and valid for use when creating a managed bot

```tl
bots.checkUsername#e3ac4c61 flags:# additional:flags.0?true username:string = Bool;
```

* ID : `#e3ac4c61`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.checkUsername/](https://tl.liveproto.dev/method/bots.checkUsername/)
* Telegram docs : [core.telegram.org/method/bots.checkUsername](https://core.telegram.org/method/bots.checkUsername)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `additional` | `true` | Flag `flags.0` |  |
| `username` | `string` | Required | Username to check; only letters, digits and underscores are allowed, must end in bot, and the full username must be 5–32 characters long |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `USERNAME_INVALID` | The provided username is not valid |
| 400 | `USERNAME_OCCUPIED` | The provided username is already occupied |
| 400 | `USERNAME_SUFFIX_MISSING` | The required bot suffix is missing from the passed username |

## Related

[`bots.addUsername`](../../method/bots.addUsername/README.md) , [`bots.removeUsername`](../../method/bots.removeUsername/README.md) , [`bots.reorderUsernames`](../../method/bots.reorderUsernames/README.md) , [`bots.toggleUsername`](../../method/bots.toggleUsername/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Changed
* [Layer 224](../../layer/224/README.md) : Added
