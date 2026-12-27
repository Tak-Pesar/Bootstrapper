[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getUnreadPollVotes

# messages.getUnreadPollVotes

Get messages containing polls with unread votes

```tl
messages.getUnreadPollVotes#43286cf2 flags:# peer:InputPeer top_msg_id:flags.0?int offset_id:int add_offset:int limit:int max_id:int min_id:int = messages.Messages;
```

* ID : `#43286cf2`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getUnreadPollVotes/](https://tl.liveproto.dev/method/messages.getUnreadPollVotes/)
* Telegram docs : [core.telegram.org/method/messages.getUnreadPollVotes](https://core.telegram.org/method/messages.getUnreadPollVotes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat to fetch unread poll votes from |
| `top_msg_id` | `int` | Optional `flags.0` | If the chat is a forum, restrict results to this topic |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here |
| `add_offset` | `int` | Required | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `max_id` | `int` | Required | Only return messages with IDs less than or equal to this value |
| `min_id` | `int` | Required | Only return messages with IDs greater than or equal to this value |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getPollVotes`](../../method/messages.getPollVotes/README.md) , [`messages.readPollVotes`](../../method/messages.readPollVotes/README.md) , [`messages.getPollResults`](../../method/messages.getPollResults/README.md) , [`messages.getUnreadMentions`](../../method/messages.getUnreadMentions/README.md) , [`messages.getUnreadReactions`](../../method/messages.getUnreadReactions/README.md) , [`messages.getDialogUnreadMarks`](../../method/messages.getDialogUnreadMarks/README.md) , [`messages.sendVote`](../../method/messages.sendVote/README.md) , [`messages.addPollAnswer`](../../method/messages.addPollAnswer/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
