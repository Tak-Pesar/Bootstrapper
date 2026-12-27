[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / readHistory

# channels.readHistory

Mark channel/supergroup history as read

```tl
channels.readHistory#cc104937 channel:InputChannel max_id:int = Bool;
```

* ID : `#cc104937`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.readHistory/](https://tl.liveproto.dev/method/channels.readHistory/)
* Telegram docs : [core.telegram.org/method/channels.readHistory](https://core.telegram.org/method/channels.readHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel/supergroup |
| `max_id` | `int` | Required | ID of message up to which messages should be marked as read |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`channels.deleteHistory`](../../method/channels.deleteHistory/README.md) , [`channels.deleteParticipantHistory`](../../method/channels.deleteParticipantHistory/README.md) , [`channels.togglePreHistoryHidden`](../../method/channels.togglePreHistoryHidden/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
