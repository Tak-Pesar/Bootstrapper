[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / ChatFull

# messages.ChatFull

Full info about a channel, supergroup, gigagroup or basic group

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.ChatFull/](https://tl.liveproto.dev/type/messages.ChatFull/)
* Telegram docs : [core.telegram.org/type/messages.ChatFull](https://core.telegram.org/type/messages.ChatFull)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.chatFull`](../../constructor/messages.chatFull/README.md) | `#e5d7d19c` | Full info about a channel, supergroup, gigagroup or basic group |

## Signature

```tl
messages.chatFull#e5d7d19c full_chat:ChatFull chats:Vector<Chat> users:Vector<User> = messages.ChatFull;
```

## Used by

### Returned by 2

[`channels.getFullChannel`](../../method/channels.getFullChannel/README.md) , [`messages.getFullChat`](../../method/messages.getFullChat/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
