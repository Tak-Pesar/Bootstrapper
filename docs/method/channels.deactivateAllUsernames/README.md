[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / deactivateAllUsernames

# channels.deactivateAllUsernames

Disable all purchased usernames of a supergroup or channel

```tl
channels.deactivateAllUsernames#a245dd3 channel:InputChannel = Bool;
```

* ID : `#0a245dd3`
* Schema : API , Layer 233
* Added : [Layer 148](../../layer/148/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.deactivateAllUsernames/](https://tl.liveproto.dev/method/channels.deactivateAllUsernames/)
* Telegram docs : [core.telegram.org/method/channels.deactivateAllUsernames](https://core.telegram.org/method/channels.deactivateAllUsernames)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Supergroup or channel |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Related

[`channels.checkUsername`](../../method/channels.checkUsername/README.md) , [`channels.reorderUsernames`](../../method/channels.reorderUsernames/README.md) , [`channels.toggleUsername`](../../method/channels.toggleUsername/README.md) , [`channels.updateUsername`](../../method/channels.updateUsername/README.md)

## Layer history

* [Layer 148](../../layer/148/README.md) : Added
