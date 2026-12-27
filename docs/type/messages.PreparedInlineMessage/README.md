[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / PreparedInlineMessage

# messages.PreparedInlineMessage

Represents a prepared inline message received via a bot's mini app, that can be sent to some chats

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.PreparedInlineMessage/](https://tl.liveproto.dev/type/messages.PreparedInlineMessage/)
* Telegram docs : [core.telegram.org/type/messages.PreparedInlineMessage](https://core.telegram.org/type/messages.PreparedInlineMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.preparedInlineMessage`](../../constructor/messages.preparedInlineMessage/README.md) | `#ff57708d` | Represents a prepared inline message received via a bot's mini app, that can be sent to some chats |

## Signature

```tl
messages.preparedInlineMessage#ff57708d query_id:long result:BotInlineResult peer_types:Vector<InlineQueryPeerType> cache_time:int users:Vector<User> = messages.PreparedInlineMessage;
```

## Used by

### Returned by 1

[`messages.getPreparedInlineMessage`](../../method/messages.getPreparedInlineMessage/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Added
