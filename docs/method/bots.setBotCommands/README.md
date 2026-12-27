[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / setBotCommands

# bots.setBotCommands

Set bot command list

```tl
bots.setBotCommands#517165a scope:BotCommandScope lang_code:string commands:Vector<BotCommand> = Bool;
```

* ID : `#0517165a`
* Schema : API , Layer 233
* Added : [Layer 112](../../layer/112/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.setBotCommands/](https://tl.liveproto.dev/method/bots.setBotCommands/)
* Telegram docs : [core.telegram.org/method/bots.setBotCommands](https://core.telegram.org/method/bots.setBotCommands)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `scope` | [`BotCommandScope`](../../type/BotCommandScope/README.md) | Required | Command scope |
| `lang_code` | `string` | Required | Language code |
| `commands` | `Vector<`[`BotCommand`](../../type/BotCommand/README.md)`>` | Required | Bot commands |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_COMMAND_DESCRIPTION_INVALID` | The specified command description is invalid |
| 400 | `BOT_COMMAND_INVALID` | The specified command is invalid |
| 400 | `LANG_CODE_INVALID` | The specified language code is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`bots.getBotCommands`](../../method/bots.getBotCommands/README.md) , [`bots.resetBotCommands`](../../method/bots.resetBotCommands/README.md) , [`bots.setBotInfo`](../../method/bots.setBotInfo/README.md) , [`bots.setBotMenuButton`](../../method/bots.setBotMenuButton/README.md) , [`bots.createBot`](../../method/bots.createBot/README.md) , [`bots.setBotBroadcastDefaultAdminRights`](../../method/bots.setBotBroadcastDefaultAdminRights/README.md) , [`bots.setBotGroupDefaultAdminRights`](../../method/bots.setBotGroupDefaultAdminRights/README.md) , [`bots.exportBotToken`](../../method/bots.exportBotToken/README.md)

## Layer history

* [Layer 130](../../layer/130/README.md) : Changed
* [Layer 112](../../layer/112/README.md) : Added
