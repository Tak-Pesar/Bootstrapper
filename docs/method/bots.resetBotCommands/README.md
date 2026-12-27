[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / resetBotCommands

# bots.resetBotCommands

Clear bot commands for the specified bot scope and language code

```tl
bots.resetBotCommands#3d8de0f9 scope:BotCommandScope lang_code:string = Bool;
```

* ID : `#3d8de0f9`
* Schema : API , Layer 233
* Added : [Layer 130](../../layer/130/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.resetBotCommands/](https://tl.liveproto.dev/method/bots.resetBotCommands/)
* Telegram docs : [core.telegram.org/method/bots.resetBotCommands](https://core.telegram.org/method/bots.resetBotCommands)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `scope` | [`BotCommandScope`](../../type/BotCommandScope/README.md) | Required | Command scope |
| `lang_code` | `string` | Required | Language code |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `LANG_CODE_INVALID` | The specified language code is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`bots.getBotCommands`](../../method/bots.getBotCommands/README.md) , [`bots.setBotCommands`](../../method/bots.setBotCommands/README.md) , [`bots.createBot`](../../method/bots.createBot/README.md) , [`bots.exportBotToken`](../../method/bots.exportBotToken/README.md) , [`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md) , [`bots.getBotInfo`](../../method/bots.getBotInfo/README.md) , [`bots.getBotRecommendations`](../../method/bots.getBotRecommendations/README.md) , [`bots.setBotInfo`](../../method/bots.setBotInfo/README.md)

## Layer history

* [Layer 130](../../layer/130/README.md) : Added
