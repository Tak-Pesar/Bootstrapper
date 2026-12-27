[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / getBotCommands

# bots.getBotCommands

Obtain a list of bot commands for the specified bot scope and language code

```tl
bots.getBotCommands#e34c0dd6 scope:BotCommandScope lang_code:string = Vector<BotCommand>;
```

* ID : `#e34c0dd6`
* Schema : API , Layer 233
* Added : [Layer 130](../../layer/130/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.getBotCommands/](https://tl.liveproto.dev/method/bots.getBotCommands/)
* Telegram docs : [core.telegram.org/method/bots.getBotCommands](https://core.telegram.org/method/bots.getBotCommands)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `scope` | [`BotCommandScope`](../../type/BotCommandScope/README.md) | Required | Command scope |
| `lang_code` | `string` | Required | Language code |

## Result

`Vector<`[`BotCommand`](../../type/BotCommand/README.md)`>`

Constructors that can be returned : [`botCommand`](../../constructor/botCommand/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`bots.resetBotCommands`](../../method/bots.resetBotCommands/README.md) , [`bots.setBotCommands`](../../method/bots.setBotCommands/README.md) , [`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md) , [`bots.getBotInfo`](../../method/bots.getBotInfo/README.md) , [`bots.getBotRecommendations`](../../method/bots.getBotRecommendations/README.md) , [`bots.getBotMenuButton`](../../method/bots.getBotMenuButton/README.md) , [`bots.getPopularAppBots`](../../method/bots.getPopularAppBots/README.md) , [`bots.createBot`](../../method/bots.createBot/README.md)

## Layer history

* [Layer 130](../../layer/130/README.md) : Added
