[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / BotPreparedInlineMessage

# messages.BotPreparedInlineMessage

Represents a prepared inline message saved by a bot, to be sent to the user via a web app

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.BotPreparedInlineMessage/](https://tl.liveproto.dev/type/messages.BotPreparedInlineMessage/)
* Telegram docs : [core.telegram.org/type/messages.BotPreparedInlineMessage](https://core.telegram.org/type/messages.BotPreparedInlineMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.botPreparedInlineMessage`](../../constructor/messages.botPreparedInlineMessage/README.md) | `#8ecf0511` | Represents a prepared inline message saved by a bot, to be sent to the user via a web app |

## Signature

```tl
messages.botPreparedInlineMessage#8ecf0511 id:string expire_date:int = messages.BotPreparedInlineMessage;
```

## Used by

### Returned by 1

[`messages.savePreparedInlineMessage`](../../method/messages.savePreparedInlineMessage/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Added
