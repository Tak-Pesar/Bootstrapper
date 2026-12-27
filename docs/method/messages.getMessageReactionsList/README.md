[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getMessageReactionsList

# messages.getMessageReactionsList

Get message reaction list, along with the sender of each reaction

```tl
messages.getMessageReactionsList#461b3f48 flags:# peer:InputPeer id:int reaction:flags.0?Reaction offset:flags.1?string limit:int = messages.MessageReactionsList;
```

* ID : `#461b3f48`
* Schema : API , Layer 233
* Added : [Layer 136](../../layer/136/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getMessageReactionsList/](https://tl.liveproto.dev/method/messages.getMessageReactionsList/)
* Telegram docs : [core.telegram.org/method/messages.getMessageReactionsList](https://core.telegram.org/method/messages.getMessageReactionsList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |
| `id` | `int` | Required | Message ID |
| `reaction` | [`Reaction`](../../type/Reaction/README.md) | Optional `flags.0` | Get only reactions of this type |
| `offset` | `string` | Optional `flags.1` | Offset for pagination (taken from the next\_offset field of the returned [messages.MessageReactionsList](../../type/messages.MessageReactionsList/README.md)); empty in the first request |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`messages.MessageReactionsList`](../../type/messages.MessageReactionsList/README.md)

Constructors that can be returned : [`messages.messageReactionsList`](../../constructor/messages.messageReactionsList/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `BROADCAST_FORBIDDEN` | Channel poll voters and reactions cannot be fetched to prevent deanonymization |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md) , [`messages.getRichMessage`](../../method/messages.getRichMessage/README.md) , [`messages.getScheduledMessages`](../../method/messages.getScheduledMessages/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Added
