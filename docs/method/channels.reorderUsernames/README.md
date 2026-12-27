[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / reorderUsernames

# channels.reorderUsernames

Reorder active usernames

```tl
channels.reorderUsernames#b45ced1d channel:InputChannel order:Vector<string> = Bool;
```

* ID : `#b45ced1d`
* Schema : API , Layer 233
* Added : [Layer 148](../../layer/148/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.reorderUsernames/](https://tl.liveproto.dev/method/channels.reorderUsernames/)
* Telegram docs : [core.telegram.org/method/channels.reorderUsernames](https://core.telegram.org/method/channels.reorderUsernames)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The supergroup or channel |
| `order` | `Vector<string>` | Required | The new order for active usernames. All active usernames must be specified |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |

## Related

[`channels.checkUsername`](../../method/channels.checkUsername/README.md) , [`channels.toggleUsername`](../../method/channels.toggleUsername/README.md) , [`channels.updateUsername`](../../method/channels.updateUsername/README.md) , [`channels.deactivateAllUsernames`](../../method/channels.deactivateAllUsernames/README.md)

## Layer history

* [Layer 148](../../layer/148/README.md) : Added
