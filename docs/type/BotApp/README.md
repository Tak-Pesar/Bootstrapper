[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BotApp

# BotApp

Contains information about a direct link Mini App

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BotApp/](https://tl.liveproto.dev/type/BotApp/)
* Telegram docs : [core.telegram.org/type/BotApp](https://core.telegram.org/type/BotApp)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`botAppNotModified`](../../constructor/botAppNotModified/README.md) | `#5da674b7` | Bot app info hasn't changed |
| [`botApp`](../../constructor/botApp/README.md) | `#95fcd1d6` | Contains information about a direct link Mini App |

## Signature

```tl
botAppNotModified#5da674b7 = BotApp;
botApp#95fcd1d6 flags:# id:long access_hash:long short_name:string title:string description:string photo:Photo document:flags.0?Document hash:long = BotApp;
```

## Used by

### Contained in 2

[`messageActionBotAllowed`](../../constructor/messageActionBotAllowed/README.md) , [`messages.botApp`](../../constructor/messages.botApp/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Added
