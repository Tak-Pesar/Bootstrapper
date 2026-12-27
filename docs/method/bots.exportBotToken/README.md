[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / exportBotToken

# bots.exportBotToken

Export the bot token of a managed bot ; can only be called by the manager bot

```tl
bots.exportBotToken#bd0d99eb bot:InputUser revoke:Bool = bots.ExportedBotToken;
```

* ID : `#bd0d99eb`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.exportBotToken/](https://tl.liveproto.dev/method/bots.exportBotToken/)
* Telegram docs : [core.telegram.org/method/bots.exportBotToken](https://core.telegram.org/method/bots.exportBotToken)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The managed bot to export the token for |
| `revoke` | [`Bool`](../../type/Bool/README.md) | Required | If [boolTrue](../../constructor/boolTrue/README.md), revoke the current token and generate a new one |

## Result

[`bots.ExportedBotToken`](../../type/bots.ExportedBotToken/README.md)

Constructors that can be returned : [`bots.exportedBotToken`](../../constructor/bots.exportedBotToken/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`bots.createBot`](../../method/bots.createBot/README.md) , [`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md) , [`bots.getBotCommands`](../../method/bots.getBotCommands/README.md) , [`bots.getBotInfo`](../../method/bots.getBotInfo/README.md) , [`bots.getBotRecommendations`](../../method/bots.getBotRecommendations/README.md) , [`bots.resetBotCommands`](../../method/bots.resetBotCommands/README.md) , [`bots.setBotCommands`](../../method/bots.setBotCommands/README.md) , [`bots.setBotInfo`](../../method/bots.setBotInfo/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
