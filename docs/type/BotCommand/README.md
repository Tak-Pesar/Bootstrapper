[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BotCommand

# BotCommand

Describes a bot command that can be used in a chat

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BotCommand/](https://tl.liveproto.dev/type/BotCommand/)
* Telegram docs : [core.telegram.org/type/BotCommand](https://core.telegram.org/type/BotCommand)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`botCommand`](../../constructor/botCommand/README.md) | `#9852d6d2` | Describes a bot command that can be used in a chat |

## Signature

```tl
botCommand#9852d6d2 flags:# ephemeral:flags.0?true command:string description:string = BotCommand;
```

## Used by

### Returned by 1

[`bots.getBotCommands`](../../method/bots.getBotCommands/README.md)

### Accepted by 1

[`bots.setBotCommands`](../../method/bots.setBotCommands/README.md)

### Contained in 2

[`botInfo`](../../constructor/botInfo/README.md) , [`updateBotCommands`](../../constructor/updateBotCommands/README.md)

## Layer history

* [Layer 31](../../layer/31/README.md) : Added
