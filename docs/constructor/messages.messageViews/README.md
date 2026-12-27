[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / messageViews

# messages.messageViews

View, forward counter + info about replies

```tl
messages.messageViews#b6c4f543 views:Vector<MessageViews> chats:Vector<Chat> users:Vector<User> = messages.MessageViews;
```

* ID : `#b6c4f543`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.messageViews/](https://tl.liveproto.dev/constructor/messages.messageViews/)
* Telegram docs : [core.telegram.org/constructor/messages.messageViews](https://core.telegram.org/constructor/messages.messageViews)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `views` | `Vector<`[`MessageViews`](../../type/MessageViews/README.md)`>` | Required | View, forward counter + info about replies |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in constructor |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in constructor |

## Type

[`messages.MessageViews`](../../type/messages.MessageViews/README.md)

## Related

[`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md) , [`messages.affectedFoundMessages`](../../constructor/messages.affectedFoundMessages/README.md) , [`messages.messageEditData`](../../constructor/messages.messageEditData/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
