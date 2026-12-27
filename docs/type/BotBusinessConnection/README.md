[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BotBusinessConnection

# BotBusinessConnection

Contains info about a bot business connection

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BotBusinessConnection/](https://tl.liveproto.dev/type/BotBusinessConnection/)
* Telegram docs : [core.telegram.org/type/BotBusinessConnection](https://core.telegram.org/type/BotBusinessConnection)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) | `#8f34b2f5` | Contains info about a bot business connection |

## Signature

```tl
botBusinessConnection#8f34b2f5 flags:# disabled:flags.1?true connection_id:string user_id:long dc_id:int date:int rights:flags.2?BusinessBotRights = BotBusinessConnection;
```

## Used by

### Contained in 1

[`updateBotBusinessConnect`](../../constructor/updateBotBusinessConnect/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
