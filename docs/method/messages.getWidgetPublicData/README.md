[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getWidgetPublicData

# messages.getWidgetPublicData

```tl
messages.getWidgetPublicData#6fc53181 peer:InputPeer msg_id:int hash:long = messages.WidgetPublicData;
```

* ID : `#6fc53181`
* Schema : API , Layer 233
* Added : [Layer 233](../../layer/233/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getWidgetPublicData/](https://tl.liveproto.dev/method/messages.getWidgetPublicData/)
* Telegram docs : [core.telegram.org/method/messages.getWidgetPublicData](https://core.telegram.org/method/messages.getWidgetPublicData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |
| `msg_id` | `int` | Required |  |
| `hash` | `long` | Required |  |

## Result

[`messages.WidgetPublicData`](../../type/messages.WidgetPublicData/README.md)

Constructors that can be returned : [`messages.widgetPublicDataNotModified`](../../constructor/messages.widgetPublicDataNotModified/README.md) , [`messages.widgetPublicData`](../../constructor/messages.widgetPublicData/README.md)

## Related

[`messages.editWidgetData`](../../method/messages.editWidgetData/README.md) , [`messages.editMessageWidgetData`](../../method/messages.editMessageWidgetData/README.md) , [`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.getMessageEditData`](../../method/messages.getMessageEditData/README.md) , [`messages.getBotWidgetQueryAnswer`](../../method/messages.getBotWidgetQueryAnswer/README.md) , [`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md) , [`messages.setBotWidgetQueryAnswer`](../../method/messages.setBotWidgetQueryAnswer/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
