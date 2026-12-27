[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / MessageViews

# messages.MessageViews

View, forward counter + info about replies

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.MessageViews/](https://tl.liveproto.dev/type/messages.MessageViews/)
* Telegram docs : [core.telegram.org/type/messages.MessageViews](https://core.telegram.org/type/messages.MessageViews)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.messageViews`](../../constructor/messages.messageViews/README.md) | `#b6c4f543` | View, forward counter + info about replies |

## Signature

```tl
messages.messageViews#b6c4f543 views:Vector<MessageViews> chats:Vector<Chat> users:Vector<User> = messages.MessageViews;
```

## Used by

### Returned by 1

[`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
