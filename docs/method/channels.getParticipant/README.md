[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / getParticipant

# channels.getParticipant

Get info about a channel/supergroup participant

```tl
channels.getParticipant#a0ab6cc6 channel:InputChannel participant:InputPeer = channels.ChannelParticipant;
```

* ID : `#a0ab6cc6`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.getParticipant/](https://tl.liveproto.dev/method/channels.getParticipant/)
* Telegram docs : [core.telegram.org/method/channels.getParticipant](https://core.telegram.org/method/channels.getParticipant)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel/supergroup |
| `participant` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Participant to get info about |

## Result

[`channels.ChannelParticipant`](../../type/channels.ChannelParticipant/README.md)

Constructors that can be returned : [`channels.channelParticipant`](../../constructor/channels.channelParticipant/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PARTICIPANT_ID_INVALID` | The specified participant ID is invalid |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |
| 400 | `USER_NOT_PARTICIPANT` | You're not a member of this supergroup/channel |

## Related

[`channels.getParticipants`](../../method/channels.getParticipants/README.md) , [`channels.deleteParticipantHistory`](../../method/channels.deleteParticipantHistory/README.md) , [`channels.toggleParticipantsHidden`](../../method/channels.toggleParticipantsHidden/README.md)

## Layer history

* [Layer 126](../../layer/126/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
