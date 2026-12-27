[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editWidgetData

# messages.editWidgetData

```tl
messages.editWidgetData#eac343c0 flags:# widget_id:long public_data:string cache_time:flags.0?int = Bool;
```

* ID : `#eac343c0`
* Schema : API , Layer 233
* Added : [Layer 233](../../layer/233/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editWidgetData/](https://tl.liveproto.dev/method/messages.editWidgetData/)
* Telegram docs : [core.telegram.org/method/messages.editWidgetData](https://core.telegram.org/method/messages.editWidgetData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `widget_id` | `long` | Required |  |
| `public_data` | `string` | Required |  |
| `cache_time` | `int` | Optional `flags.0` |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.editMessageWidgetData`](../../method/messages.editMessageWidgetData/README.md) , [`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.getWidgetPublicData`](../../method/messages.getWidgetPublicData/README.md) , [`messages.getMessageEditData`](../../method/messages.getMessageEditData/README.md) , [`messages.sendWebViewData`](../../method/messages.sendWebViewData/README.md) , [`messages.getBotWidgetQueryAnswer`](../../method/messages.getBotWidgetQueryAnswer/README.md) , [`messages.setBotWidgetQueryAnswer`](../../method/messages.setBotWidgetQueryAnswer/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
