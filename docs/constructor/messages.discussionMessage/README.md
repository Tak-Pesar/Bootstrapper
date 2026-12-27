[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / discussionMessage

# messages.discussionMessage

Information about a message thread

```tl
messages.discussionMessage#a6341782 flags:# messages:Vector<Message> max_id:flags.0?int read_inbox_max_id:flags.1?int read_outbox_max_id:flags.2?int unread_count:int chats:Vector<Chat> users:Vector<User> = messages.DiscussionMessage;
```

* ID : `#a6341782`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.discussionMessage/](https://tl.liveproto.dev/constructor/messages.discussionMessage/)
* Telegram docs : [core.telegram.org/constructor/messages.discussionMessage](https://core.telegram.org/constructor/messages.discussionMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | The messages from which the thread starts. The messages are returned in reverse chronological order (i.e., in order of decreasing message ID) |
| `max_id` | `int` | Optional `flags.0` | Message ID of latest reply in this thread |
| `read_inbox_max_id` | `int` | Optional `flags.1` | Message ID of latest read incoming message in this thread |
| `read_outbox_max_id` | `int` | Optional `flags.2` | Message ID of latest read outgoing message in this thread |
| `unread_count` | `int` | Required | Number of unread messages |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in constructor |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in constructor |

## Type

[`messages.DiscussionMessage`](../../type/messages.DiscussionMessage/README.md)

## Related

[`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.messageViews`](../../constructor/messages.messageViews/README.md) , [`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md) , [`messages.affectedFoundMessages`](../../constructor/messages.affectedFoundMessages/README.md) , [`messages.messageEditData`](../../constructor/messages.messageEditData/README.md)

## Layer history

* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Added
