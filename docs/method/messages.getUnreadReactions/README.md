[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getUnreadReactions

# messages.getUnreadReactions

Get unread reactions to messages you sent

```tl
messages.getUnreadReactions#bd7f90ac flags:# peer:InputPeer top_msg_id:flags.0?int saved_peer_id:flags.1?InputPeer offset_id:int add_offset:int limit:int max_id:int min_id:int = messages.Messages;
```

* ID : `#bd7f90ac`
* Schema : API , Layer 233
* Added : [Layer 138](../../layer/138/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getUnreadReactions/](https://tl.liveproto.dev/method/messages.getUnreadReactions/)
* Telegram docs : [core.telegram.org/method/messages.getUnreadReactions](https://core.telegram.org/method/messages.getUnreadReactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |
| `top_msg_id` | `int` | Optional `flags.0` | If set, considers only reactions to messages within the specified forum topic |
| `saved_peer_id` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.1` | If set, must be equal to the ID of a monoforum topic: will affect that topic in the monoforum passed in peer |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here |
| `add_offset` | `int` | Required | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `max_id` | `int` | Required | Only return reactions for messages up until this message ID |
| `min_id` | `int` | Required | Only return reactions for messages starting from this message ID |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md) , [`messages.getTopReactions`](../../method/messages.getTopReactions/README.md) , [`messages.getUnreadMentions`](../../method/messages.getUnreadMentions/README.md) , [`messages.getDefaultTagReactions`](../../method/messages.getDefaultTagReactions/README.md) , [`messages.getDialogUnreadMarks`](../../method/messages.getDialogUnreadMarks/README.md) , [`messages.getMessageReactionsList`](../../method/messages.getMessageReactionsList/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 138](../../layer/138/README.md) : Added
