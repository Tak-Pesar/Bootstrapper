[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getAttachMenuBot

# messages.getAttachMenuBot

Returns attachment menu entry for a bot mini app that can be launched from the attachment menu

```tl
messages.getAttachMenuBot#77216192 bot:InputUser = AttachMenuBotsBot;
```

* ID : `#77216192`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getAttachMenuBot/](https://tl.liveproto.dev/method/messages.getAttachMenuBot/)
* Telegram docs : [core.telegram.org/method/messages.getAttachMenuBot](https://core.telegram.org/method/messages.getAttachMenuBot)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | Bot ID |

## Result

[`AttachMenuBotsBot`](../../type/AttachMenuBotsBot/README.md)

Constructors that can be returned : [`attachMenuBotsBot`](../../constructor/attachMenuBotsBot/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`messages.getAttachMenuBots`](../../method/messages.getAttachMenuBots/README.md) , [`messages.toggleBotInAttachMenu`](../../method/messages.toggleBotInAttachMenu/README.md) , [`messages.getBotApp`](../../method/messages.getBotApp/README.md) , [`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.getBotWidgetQueryAnswer`](../../method/messages.getBotWidgetQueryAnswer/README.md) , [`messages.startBot`](../../method/messages.startBot/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
