[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / channelMessages

# messages.channelMessages

Channel messages

```tl
messages.channelMessages#c776ba4e flags:# inexact:flags.1?true pts:int count:int offset_id_offset:flags.2?int messages:Vector<Message> topics:Vector<ForumTopic> chats:Vector<Chat> users:Vector<User> = messages.Messages;
```

* ID : `#c776ba4e`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.channelMessages/](https://tl.liveproto.dev/constructor/messages.channelMessages/)
* Telegram docs : [core.telegram.org/constructor/messages.channelMessages](https://core.telegram.org/constructor/messages.channelMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `inexact` | `true` | Flag `flags.1` | If set, returned results may be inexact |
| `pts` | `int` | Required | Event count after generation |
| `count` | `int` | Required | Total number of results were found server-side (may not be all included here) |
| `offset_id_offset` | `int` | Optional `flags.2` | Indicates the absolute position of messages\[0\] within the total result set with count count. This is useful, for example, if the result was fetched using offset\_id, and we need to display a progress/total counter (like photo 134 of 200, for all media in a chat, we could simply use photo ${offset\_id\_offset} of ${count} |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | Found messages |
| `topics` | `Vector<`[`ForumTopic`](../../type/ForumTopic/README.md)`>` | Required | Forum topic information |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users |

## Type

[`messages.Messages`](../../type/messages.Messages/README.md)

Other constructors of this type : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Related

[`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.messageViews`](../../constructor/messages.messageViews/README.md) , [`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md) , [`messages.affectedFoundMessages`](../../constructor/messages.affectedFoundMessages/README.md) , [`messages.messageEditData`](../../constructor/messages.messageEditData/README.md)

## Layer history

* [Layer 149](../../layer/149/README.md) : Changed
* [Layer 120](../../layer/120/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
