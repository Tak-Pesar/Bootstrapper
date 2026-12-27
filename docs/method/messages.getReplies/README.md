[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getReplies

# messages.getReplies

Get messages in a reply thread

```tl
messages.getReplies#22ddd30c peer:InputPeer msg_id:int offset_id:int offset_date:int add_offset:int limit:int max_id:int min_id:int hash:long = messages.Messages;
```

* ID : `#22ddd30c`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getReplies/](https://tl.liveproto.dev/method/messages.getReplies/)
* Telegram docs : [core.telegram.org/method/messages.getReplies](https://core.telegram.org/method/messages.getReplies)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |
| `msg_id` | `int` | Required | Message ID |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here |
| `offset_date` | `int` | Required | Offsets for pagination, for more info click here |
| `add_offset` | `int` | Required | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `max_id` | `int` | Required | If a positive value was transferred, the method will return only messages with ID smaller than max\_id |
| `min_id` | `int` | Required | If a positive value was transferred, the method will return only messages with ID bigger than min\_id |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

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
| 400 | `TOPIC_ID_INVALID` | The specified topic ID is invalid |

## Related

[`messages.getQuickReplies`](../../method/messages.getQuickReplies/README.md) , [`messages.reorderQuickReplies`](../../method/messages.reorderQuickReplies/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Added
