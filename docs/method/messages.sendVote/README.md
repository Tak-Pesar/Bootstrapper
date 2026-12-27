[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendVote

# messages.sendVote

Vote in a poll

```tl
messages.sendVote#10ea6184 peer:InputPeer msg_id:int options:Vector<bytes> = Updates;
```

* ID : `#10ea6184`
* Schema : API , Layer 233
* Added : [Layer 91](../../layer/91/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendVote/](https://tl.liveproto.dev/method/messages.sendVote/)
* Telegram docs : [core.telegram.org/method/messages.sendVote](https://core.telegram.org/method/messages.sendVote)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat where the poll was sent |
| `msg_id` | `int` | Required | The message ID of the poll |
| `options` | `Vector<bytes>` | Required | The options that were chosen |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MESSAGE_POLL_CLOSED` | Poll closed |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `OPTIONS_TOO_MUCH` | Too many options provided |
| 400 | `OPTION_INVALID` | Invalid option selected |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 406 | `POLL_COUNTRY_RESTRICTED` | Users from the current user's country cannot vote in this country-restricted poll |
| 406 | `POLL_MEMBER_RESTRICTED` | Only channel subscribers can vote in this poll |
| 400 | `REVOTE_NOT_ALLOWED` | You cannot change your vote |

## Related

[`messages.getPollVotes`](../../method/messages.getPollVotes/README.md) , [`messages.readPollVotes`](../../method/messages.readPollVotes/README.md) , [`messages.getUnreadPollVotes`](../../method/messages.getUnreadPollVotes/README.md)

## Layer history

* [Layer 91](../../layer/91/README.md) : Added
