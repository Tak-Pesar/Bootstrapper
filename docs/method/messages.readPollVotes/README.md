[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / readPollVotes

# messages.readPollVotes

Mark all unread poll votes in a chat as read

```tl
messages.readPollVotes#1720b4d8 flags:# peer:InputPeer top_msg_id:flags.0?int = messages.AffectedHistory;
```

* ID : `#1720b4d8`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.readPollVotes/](https://tl.liveproto.dev/method/messages.readPollVotes/)
* Telegram docs : [core.telegram.org/method/messages.readPollVotes](https://core.telegram.org/method/messages.readPollVotes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat to mark poll votes as read in |
| `top_msg_id` | `int` | Optional `flags.0` | If the chat is a forum, restrict to this topic |

## Result

[`messages.AffectedHistory`](../../type/messages.AffectedHistory/README.md)

Constructors that can be returned : [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getPollVotes`](../../method/messages.getPollVotes/README.md) , [`messages.getUnreadPollVotes`](../../method/messages.getUnreadPollVotes/README.md) , [`messages.sendVote`](../../method/messages.sendVote/README.md) , [`messages.addPollAnswer`](../../method/messages.addPollAnswer/README.md) , [`messages.deletePollAnswer`](../../method/messages.deletePollAnswer/README.md) , [`messages.getPollResults`](../../method/messages.getPollResults/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
