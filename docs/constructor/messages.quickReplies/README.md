[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / quickReplies

# messages.quickReplies

Info about quick reply shortcuts

```tl
messages.quickReplies#c68d6695 quick_replies:Vector<QuickReply> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.QuickReplies;
```

* ID : `#c68d6695`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.quickReplies/](https://tl.liveproto.dev/constructor/messages.quickReplies/)
* Telegram docs : [core.telegram.org/constructor/messages.quickReplies](https://core.telegram.org/constructor/messages.quickReplies)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `quick_replies` | `Vector<`[`QuickReply`](../../type/QuickReply/README.md)`>` | Required | Quick reply shortcuts |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | Messages mentioned in quick\_replies |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`messages.QuickReplies`](../../type/messages.QuickReplies/README.md)

Other constructors of this type : [`messages.quickRepliesNotModified`](../../constructor/messages.quickRepliesNotModified/README.md)

## Related

[`messages.quickRepliesNotModified`](../../constructor/messages.quickRepliesNotModified/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
