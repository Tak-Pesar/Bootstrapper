[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / BotApp

# messages.BotApp

Contains information about a direct link Mini App

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.BotApp/](https://tl.liveproto.dev/type/messages.BotApp/)
* Telegram docs : [core.telegram.org/type/messages.BotApp](https://core.telegram.org/type/messages.BotApp)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.botApp`](../../constructor/messages.botApp/README.md) | `#eb50adf5` | Contains information about a direct link Mini App |

## Signature

```tl
messages.botApp#eb50adf5 flags:# inactive:flags.0?true request_write_access:flags.1?true has_settings:flags.2?true app:BotApp = messages.BotApp;
```

## Used by

### Returned by 1

[`messages.getBotApp`](../../method/messages.getBotApp/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Added
