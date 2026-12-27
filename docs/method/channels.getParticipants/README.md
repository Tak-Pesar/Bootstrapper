[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / getParticipants

# channels.getParticipants

Get the participants of a supergroup/channel

```tl
channels.getParticipants#77ced9d0 channel:InputChannel filter:ChannelParticipantsFilter offset:int limit:int hash:long = channels.ChannelParticipants;
```

* ID : `#77ced9d0`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.getParticipants/](https://tl.liveproto.dev/method/channels.getParticipants/)
* Telegram docs : [core.telegram.org/method/channels.getParticipants](https://core.telegram.org/method/channels.getParticipants)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel |
| `filter` | [`ChannelParticipantsFilter`](../../type/ChannelParticipantsFilter/README.md) | Required | Which participant types to fetch |
| `offset` | `int` | Required | Offset |
| `limit` | `int` | Required | Limit |
| `hash` | `long` | Required | Hash |

## Result

[`channels.ChannelParticipants`](../../type/channels.ChannelParticipants/README.md)

Constructors that can be returned : [`channels.channelParticipants`](../../constructor/channels.channelParticipants/README.md) , [`channels.channelParticipantsNotModified`](../../constructor/channels.channelParticipantsNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_MONOFORUM_UNSUPPORTED` | Monoforums do not support this feature |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`channels.getParticipant`](../../method/channels.getParticipant/README.md) , [`channels.deleteParticipantHistory`](../../method/channels.deleteParticipantHistory/README.md) , [`channels.toggleParticipantsHidden`](../../method/channels.toggleParticipantsHidden/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
