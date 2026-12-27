[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botCommand

# botCommand

Describes a bot command that can be used in a chat

```tl
botCommand#9852d6d2 flags:# ephemeral:flags.0?true command:string description:string = BotCommand;
```

* ID : `#9852d6d2`
* Schema : API , Layer 233
* Added : [Layer 31](../../layer/31/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botCommand/](https://tl.liveproto.dev/constructor/botCommand/)
* Telegram docs : [core.telegram.org/constructor/botCommand](https://core.telegram.org/constructor/botCommand)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `ephemeral` | `true` | Flag `flags.0` |  |
| `command` | `string` | Required | /command name |
| `description` | `string` | Required | Description of the command |

## Type

[`BotCommand`](../../type/BotCommand/README.md)

## Related

[`textBotCommand`](../../constructor/textBotCommand/README.md) , [`updateBotCommands`](../../constructor/updateBotCommands/README.md) , [`botCommandScopeChats`](../../constructor/botCommandScopeChats/README.md) , [`botCommandScopeDefault`](../../constructor/botCommandScopeDefault/README.md) , [`botCommandScopePeer`](../../constructor/botCommandScopePeer/README.md) , [`botCommandScopeUsers`](../../constructor/botCommandScopeUsers/README.md) , [`botMenuButtonCommands`](../../constructor/botMenuButtonCommands/README.md) , [`messageEntityBotCommand`](../../constructor/messageEntityBotCommand/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Added
