[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getBotApp

# messages.getBotApp

Obtain information about a direct link Mini App

```tl
messages.getBotApp#34fdc5c3 app:InputBotApp hash:long = messages.BotApp;
```

* ID : `#34fdc5c3`
* Schema : API , Layer 233
* Added : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getBotApp/](https://tl.liveproto.dev/method/messages.getBotApp/)
* Telegram docs : [core.telegram.org/method/messages.getBotApp](https://core.telegram.org/method/messages.getBotApp)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `app` | [`InputBotApp`](../../type/InputBotApp/README.md) | Required | Bot app information obtained from a Direct Mini App deep link |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.BotApp`](../../type/messages.BotApp/README.md)

Constructors that can be returned : [`messages.botApp`](../../constructor/messages.botApp/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_APP_BOT_INVALID` | The bot\_id passed in the [inputBotAppShortName](../../constructor/inputBotAppShortName/README.md) constructor is invalid |
| 400 | `BOT_APP_INVALID` | The specified bot app is invalid |
| 400 | `BOT_APP_SHORTNAME_INVALID` | The specified bot app short name is invalid |

## Related

[`messages.getAttachMenuBot`](../../method/messages.getAttachMenuBot/README.md) , [`messages.getAttachMenuBots`](../../method/messages.getAttachMenuBots/README.md) , [`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.getBotWidgetQueryAnswer`](../../method/messages.getBotWidgetQueryAnswer/README.md) , [`messages.startBot`](../../method/messages.startBot/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Added
