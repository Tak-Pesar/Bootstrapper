[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inlineBotSwitchPM

# inlineBotSwitchPM

The bot requested the user to message them in private

```tl
inlineBotSwitchPM#3c20629f text:string start_param:string = InlineBotSwitchPM;
```

* ID : `#3c20629f`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inlineBotSwitchPM/](https://tl.liveproto.dev/constructor/inlineBotSwitchPM/)
* Telegram docs : [core.telegram.org/constructor/inlineBotSwitchPM](https://core.telegram.org/constructor/inlineBotSwitchPM)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `text` | `string` | Required | Text for the button that switches the user to a private chat with the bot and sends the bot a start message with the parameter start\_parameter (can be empty) |
| `start_param` | `string` | Required | The parameter for the /start parameter |

## Type

[`InlineBotSwitchPM`](../../type/InlineBotSwitchPM/README.md)

## Related

[`inlineQueryPeerTypeBotPM`](../../constructor/inlineQueryPeerTypeBotPM/README.md) , [`inlineQueryPeerTypeSameBotPM`](../../constructor/inlineQueryPeerTypeSameBotPM/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`botInlineMessageText`](../../constructor/botInlineMessageText/README.md) , [`botInlineMessageWidget`](../../constructor/botInlineMessageWidget/README.md) , [`inlineBotWebView`](../../constructor/inlineBotWebView/README.md) , [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md)

## Layer history

* [Layer 51](../../layer/51/README.md) : Added
