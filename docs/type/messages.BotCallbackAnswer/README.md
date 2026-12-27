[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / BotCallbackAnswer

# messages.BotCallbackAnswer

Callback answer of bot

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.BotCallbackAnswer/](https://tl.liveproto.dev/type/messages.BotCallbackAnswer/)
* Telegram docs : [core.telegram.org/type/messages.BotCallbackAnswer](https://core.telegram.org/type/messages.BotCallbackAnswer)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.botCallbackAnswer`](../../constructor/messages.botCallbackAnswer/README.md) | `#36585ea4` | Callback answer sent by the bot in response to a button press |

## Signature

```tl
messages.botCallbackAnswer#36585ea4 flags:# alert:flags.1?true has_url:flags.3?true native_ui:flags.4?true message:flags.0?string url:flags.2?string cache_time:int = messages.BotCallbackAnswer;
```

## Used by

### Returned by 2

[`ephemeral.getCallbackAnswer`](../../method/ephemeral.getCallbackAnswer/README.md) , [`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md)

## Layer history

* [Layer 51](../../layer/51/README.md) : Added
