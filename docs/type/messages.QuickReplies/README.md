[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / QuickReplies

# messages.QuickReplies

Info about quick reply shortcuts

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.QuickReplies/](https://tl.liveproto.dev/type/messages.QuickReplies/)
* Telegram docs : [core.telegram.org/type/messages.QuickReplies](https://core.telegram.org/type/messages.QuickReplies)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.quickReplies`](../../constructor/messages.quickReplies/README.md) | `#c68d6695` | Info about quick reply shortcuts |
| [`messages.quickRepliesNotModified`](../../constructor/messages.quickRepliesNotModified/README.md) | `#5f91eb5b` | Info about quick reply shortcuts hasn't changed |

## Signature

```tl
messages.quickReplies#c68d6695 quick_replies:Vector<QuickReply> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.QuickReplies;
messages.quickRepliesNotModified#5f91eb5b = messages.QuickReplies;
```

## Used by

### Returned by 1

[`messages.getQuickReplies`](../../method/messages.getQuickReplies/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
