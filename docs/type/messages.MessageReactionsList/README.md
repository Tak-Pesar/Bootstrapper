[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / MessageReactionsList

# messages.MessageReactionsList

List of peers that reacted to a specific message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.MessageReactionsList/](https://tl.liveproto.dev/type/messages.MessageReactionsList/)
* Telegram docs : [core.telegram.org/type/messages.MessageReactionsList](https://core.telegram.org/type/messages.MessageReactionsList)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.messageReactionsList`](../../constructor/messages.messageReactionsList/README.md) | `#31bd492d` | List of peers that reacted to a specific message |

## Signature

```tl
messages.messageReactionsList#31bd492d flags:# count:int reactions:Vector<MessagePeerReaction> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = messages.MessageReactionsList;
```

## Used by

### Returned by 1

[`messages.getMessageReactionsList`](../../method/messages.getMessageReactionsList/README.md)

## Layer history

* [Layer 136](../../layer/136/README.md) : Added
