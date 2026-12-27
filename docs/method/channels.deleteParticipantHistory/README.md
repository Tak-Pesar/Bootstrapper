[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / deleteParticipantHistory

# channels.deleteParticipantHistory

Delete all messages sent by a specific participant of a given supergroup

```tl
channels.deleteParticipantHistory#367544db channel:InputChannel participant:InputPeer = messages.AffectedHistory;
```

* ID : `#367544db`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.deleteParticipantHistory/](https://tl.liveproto.dev/method/channels.deleteParticipantHistory/)
* Telegram docs : [core.telegram.org/method/channels.deleteParticipantHistory](https://core.telegram.org/method/channels.deleteParticipantHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Supergroup |
| `participant` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The participant whose messages should be deleted |

## Result

[`messages.AffectedHistory`](../../type/messages.AffectedHistory/README.md)

Constructors that can be returned : [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PARTICIPANT_ID_INVALID` | The specified participant ID is invalid |

## Related

[`channels.deleteHistory`](../../method/channels.deleteHistory/README.md) , [`channels.getParticipant`](../../method/channels.getParticipant/README.md) , [`channels.getParticipants`](../../method/channels.getParticipants/README.md) , [`channels.readHistory`](../../method/channels.readHistory/README.md) , [`channels.toggleParticipantsHidden`](../../method/channels.toggleParticipantsHidden/README.md) , [`channels.togglePreHistoryHidden`](../../method/channels.togglePreHistoryHidden/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Added
