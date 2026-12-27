[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / checkUsername

# channels.checkUsername

Check if a username is free and can be assigned to a channel/supergroup

```tl
channels.checkUsername#10e6bd2c channel:InputChannel username:string = Bool;
```

* ID : `#10e6bd2c`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.checkUsername/](https://tl.liveproto.dev/method/channels.checkUsername/)
* Telegram docs : [core.telegram.org/method/channels.checkUsername](https://core.telegram.org/method/channels.checkUsername)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The channel/supergroup that will assigned the specified username |
| `username` | `string` | Required | The username to check |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNELS_ADMIN_PUBLIC_TOO_MUCH` | You're admin of too many public channels, make some channels private to change the username of this channel |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USERNAME_INVALID` | The provided username is not valid |
| 400 | `USERNAME_OCCUPIED` | The provided username is already occupied |
| 400 | `USERNAME_PURCHASE_AVAILABLE` | The specified username can be purchased on https://fragment.com |

## Related

[`channels.reorderUsernames`](../../method/channels.reorderUsernames/README.md) , [`channels.toggleUsername`](../../method/channels.toggleUsername/README.md) , [`channels.updateUsername`](../../method/channels.updateUsername/README.md) , [`channels.deactivateAllUsernames`](../../method/channels.deactivateAllUsernames/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
