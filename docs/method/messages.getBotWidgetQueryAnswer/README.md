[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getBotWidgetQueryAnswer

# messages.getBotWidgetQueryAnswer

```tl
messages.getBotWidgetQueryAnswer#5c550579 peer:InputPeer msg_id:int query_type:WidgetQueryType data:bytes = messages.BotWidgetQueryAnswer;
```

* ID : `#5c550579`
* Schema : API , Layer 233
* Added : [Layer 233](../../layer/233/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getBotWidgetQueryAnswer/](https://tl.liveproto.dev/method/messages.getBotWidgetQueryAnswer/)
* Telegram docs : [core.telegram.org/method/messages.getBotWidgetQueryAnswer](https://core.telegram.org/method/messages.getBotWidgetQueryAnswer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |
| `msg_id` | `int` | Required |  |
| `query_type` | [`WidgetQueryType`](../../type/WidgetQueryType/README.md) | Required |  |
| `data` | `bytes` | Required |  |

## Result

[`messages.BotWidgetQueryAnswer`](../../type/messages.BotWidgetQueryAnswer/README.md)

Constructors that can be returned : [`messages.botWidgetQueryAnswer`](../../constructor/messages.botWidgetQueryAnswer/README.md)

## Related

[`messages.setBotWidgetQueryAnswer`](../../method/messages.setBotWidgetQueryAnswer/README.md) , [`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`messages.setBotCallbackAnswer`](../../method/messages.setBotCallbackAnswer/README.md) , [`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.getBotApp`](../../method/messages.getBotApp/README.md) , [`messages.getAttachMenuBot`](../../method/messages.getAttachMenuBot/README.md) , [`messages.getAttachMenuBots`](../../method/messages.getAttachMenuBots/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
