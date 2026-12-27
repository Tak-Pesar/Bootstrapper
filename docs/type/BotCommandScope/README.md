[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BotCommandScope

# BotCommandScope

Represents a scope where the bot commands, specified using [bots.setBotCommands](../../method/bots.setBotCommands/README.md) will be valid

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BotCommandScope/](https://tl.liveproto.dev/type/BotCommandScope/)
* Telegram docs : [core.telegram.org/type/BotCommandScope](https://core.telegram.org/type/BotCommandScope)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`botCommandScopeDefault`](../../constructor/botCommandScopeDefault/README.md) | `#2f6cb2ab` | The commands will be valid in all dialogs |
| [`botCommandScopeUsers`](../../constructor/botCommandScopeUsers/README.md) | `#3c4f04d8` | The specified bot commands will only be valid in all private chats with users |
| [`botCommandScopeChats`](../../constructor/botCommandScopeChats/README.md) | `#6fe1a881` | The specified bot commands will be valid in all groups and supergroups |
| [`botCommandScopeChatAdmins`](../../constructor/botCommandScopeChatAdmins/README.md) | `#b9aa606a` | The specified bot commands will be valid only for chat administrators, in all groups and supergroups |
| [`botCommandScopePeer`](../../constructor/botCommandScopePeer/README.md) | `#db9d897d` | The specified bot commands will be valid only in a specific dialog |
| [`botCommandScopePeerAdmins`](../../constructor/botCommandScopePeerAdmins/README.md) | `#3fd863d1` | The specified bot commands will be valid for all admins of the specified group or supergroup |
| [`botCommandScopePeerUser`](../../constructor/botCommandScopePeerUser/README.md) | `#0a1321f3` | The specified bot commands will be valid only for a specific user in the specified group or supergroup |

## Signature

```tl
botCommandScopeDefault#2f6cb2ab = BotCommandScope;
botCommandScopeUsers#3c4f04d8 = BotCommandScope;
botCommandScopeChats#6fe1a881 = BotCommandScope;
botCommandScopeChatAdmins#b9aa606a = BotCommandScope;
botCommandScopePeer#db9d897d peer:InputPeer = BotCommandScope;
botCommandScopePeerAdmins#3fd863d1 peer:InputPeer = BotCommandScope;
botCommandScopePeerUser#a1321f3 peer:InputPeer user_id:InputUser = BotCommandScope;
```

## Used by

### Accepted by 3

[`bots.getBotCommands`](../../method/bots.getBotCommands/README.md) , [`bots.resetBotCommands`](../../method/bots.resetBotCommands/README.md) , [`bots.setBotCommands`](../../method/bots.setBotCommands/README.md)

## Layer history

* [Layer 130](../../layer/130/README.md) : Added
