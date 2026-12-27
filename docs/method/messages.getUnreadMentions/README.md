[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getUnreadMentions

# messages.getUnreadMentions

Get unread messages where we were mentioned

```tl
messages.getUnreadMentions#f107e790 flags:# peer:InputPeer top_msg_id:flags.0?int offset_id:int add_offset:int limit:int max_id:int min_id:int = messages.Messages;
```

* ID : `#f107e790`
* Schema : API , Layer 233
* Added : [Layer 71](../../layer/71/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getUnreadMentions/](https://tl.liveproto.dev/method/messages.getUnreadMentions/)
* Telegram docs : [core.telegram.org/method/messages.getUnreadMentions](https://core.telegram.org/method/messages.getUnreadMentions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where to look for mentions |
| `top_msg_id` | `int` | Optional `flags.0` | If set, considers only messages within the specified forum topic |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here |
| `add_offset` | `int` | Required | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `max_id` | `int` | Required | Maximum message ID to return, see pagination |
| `min_id` | `int` | Required | Minimum message ID to return, see pagination |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getUnreadReactions`](../../method/messages.getUnreadReactions/README.md) , [`messages.getDialogUnreadMarks`](../../method/messages.getDialogUnreadMarks/README.md) , [`messages.getUnreadPollVotes`](../../method/messages.getUnreadPollVotes/README.md) , [`messages.readMentions`](../../method/messages.readMentions/README.md) , [`messages.markDialogUnread`](../../method/messages.markDialogUnread/README.md)

## Layer history

* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 71](../../layer/71/README.md) : Added
