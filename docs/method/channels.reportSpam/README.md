[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / reportSpam

# channels.reportSpam

Reports some messages from a user in a supergroup as spam; requires administrator rights in the supergroup

```tl
channels.reportSpam#f44a8315 channel:InputChannel participant:InputPeer id:Vector<int> = Bool;
```

* ID : `#f44a8315`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.reportSpam/](https://tl.liveproto.dev/method/channels.reportSpam/)
* Telegram docs : [core.telegram.org/method/channels.reportSpam](https://core.telegram.org/method/channels.reportSpam)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Supergroup |
| `participant` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Participant whose messages should be reported |
| `id` | `Vector<int>` | Required | IDs of spam messages |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`channels.reportAntiSpamFalsePositive`](../../method/channels.reportAntiSpamFalsePositive/README.md) , [`channels.toggleAntiSpam`](../../method/channels.toggleAntiSpam/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
