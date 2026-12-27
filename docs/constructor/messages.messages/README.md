[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / messages

# messages.messages

Full list of messages with auxiliary data

```tl
messages.messages#1d73e7ea messages:Vector<Message> topics:Vector<ForumTopic> chats:Vector<Chat> users:Vector<User> = messages.Messages;
```

* ID : `#1d73e7ea`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.messages/](https://tl.liveproto.dev/constructor/messages.messages/)
* Telegram docs : [core.telegram.org/constructor/messages.messages](https://core.telegram.org/constructor/messages.messages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | List of messages |
| `topics` | `Vector<`[`ForumTopic`](../../type/ForumTopic/README.md)`>` | Required | Forum topics the returned messages belong to |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | List of chats mentioned in dialogs |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users mentioned in messages and chats |

## Type

[`messages.Messages`](../../type/messages.Messages/README.md)

Other constructors of this type : [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Related

[`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.messageViews`](../../constructor/messages.messageViews/README.md) , [`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md) , [`messages.affectedFoundMessages`](../../constructor/messages.affectedFoundMessages/README.md) , [`messages.messageEditData`](../../constructor/messages.messageEditData/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
