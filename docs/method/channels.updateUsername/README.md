[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / updateUsername

# channels.updateUsername

Change or remove the username of a supergroup/channel

```tl
channels.updateUsername#3514b3de channel:InputChannel username:string = Bool;
```

* ID : `#3514b3de`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.updateUsername/](https://tl.liveproto.dev/method/channels.updateUsername/)
* Telegram docs : [core.telegram.org/method/channels.updateUsername](https://core.telegram.org/method/channels.updateUsername)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel |
| `username` | `string` | Required | New username, pass an empty string to remove the username |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNELS_ADMIN_PUBLIC_TOO_MUCH` | You're admin of too many public channels, make some channels private to change the username of this channel |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `USERNAME_INVALID` | The provided username is not valid |
| 400 | `USERNAME_NOT_MODIFIED` | The username was not modified |
| 400 | `USERNAME_OCCUPIED` | The provided username is already occupied |
| 400 | `USERNAME_PURCHASE_AVAILABLE` | The specified username can be purchased on https://fragment.com |

## Related

[`channels.checkUsername`](../../method/channels.checkUsername/README.md) , [`channels.reorderUsernames`](../../method/channels.reorderUsernames/README.md) , [`channels.toggleUsername`](../../method/channels.toggleUsername/README.md) , [`channels.deactivateAllUsernames`](../../method/channels.deactivateAllUsernames/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
