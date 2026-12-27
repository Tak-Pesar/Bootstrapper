[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / toggleUsername

# channels.toggleUsername

Activate or deactivate a purchased fragment.com username associated to a supergroup or channel we own

```tl
channels.toggleUsername#50f24105 channel:InputChannel username:string active:Bool = Bool;
```

* ID : `#50f24105`
* Schema : API , Layer 233
* Added : [Layer 148](../../layer/148/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.toggleUsername/](https://tl.liveproto.dev/method/channels.toggleUsername/)
* Telegram docs : [core.telegram.org/method/channels.toggleUsername](https://core.telegram.org/method/channels.toggleUsername)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Supergroup or channel |
| `username` | `string` | Required | Username |
| `active` | [`Bool`](../../type/Bool/README.md) | Required | Whether to activate or deactivate the username |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `USERNAMES_ACTIVE_TOO_MUCH` | The maximum number of active usernames was reached |
| 400 | `USERNAME_INVALID` | The provided username is not valid |
| 400 | `USERNAME_NOT_MODIFIED` | The username was not modified |

## Related

[`channels.checkUsername`](../../method/channels.checkUsername/README.md) , [`channels.reorderUsernames`](../../method/channels.reorderUsernames/README.md) , [`channels.updateUsername`](../../method/channels.updateUsername/README.md) , [`channels.deactivateAllUsernames`](../../method/channels.deactivateAllUsernames/README.md)

## Layer history

* [Layer 148](../../layer/148/README.md) : Added
