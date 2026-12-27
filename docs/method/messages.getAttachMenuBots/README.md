[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getAttachMenuBots

# messages.getAttachMenuBots

Returns installed attachment menu bot mini apps

```tl
messages.getAttachMenuBots#16fcc2cb hash:long = AttachMenuBots;
```

* ID : `#16fcc2cb`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getAttachMenuBots/](https://tl.liveproto.dev/method/messages.getAttachMenuBots/)
* Telegram docs : [core.telegram.org/method/messages.getAttachMenuBots](https://core.telegram.org/method/messages.getAttachMenuBots)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`AttachMenuBots`](../../type/AttachMenuBots/README.md)

Constructors that can be returned : [`attachMenuBotsNotModified`](../../constructor/attachMenuBotsNotModified/README.md) , [`attachMenuBots`](../../constructor/attachMenuBots/README.md)

## Related

[`messages.getAttachMenuBot`](../../method/messages.getAttachMenuBot/README.md) , [`messages.toggleBotInAttachMenu`](../../method/messages.toggleBotInAttachMenu/README.md) , [`messages.getBotApp`](../../method/messages.getBotApp/README.md) , [`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.getBotWidgetQueryAnswer`](../../method/messages.getBotWidgetQueryAnswer/README.md) , [`messages.startBot`](../../method/messages.startBot/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
