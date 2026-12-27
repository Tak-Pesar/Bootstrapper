[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setBotWidgetQueryAnswer

# messages.setBotWidgetQueryAnswer

```tl
messages.setBotWidgetQueryAnswer#f8cdec6a flags:# query_id:long result:flags.0?string = Bool;
```

* ID : `#f8cdec6a`
* Schema : API , Layer 233
* Added : [Layer 233](../../layer/233/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setBotWidgetQueryAnswer/](https://tl.liveproto.dev/method/messages.setBotWidgetQueryAnswer/)
* Telegram docs : [core.telegram.org/method/messages.setBotWidgetQueryAnswer](https://core.telegram.org/method/messages.setBotWidgetQueryAnswer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `query_id` | `long` | Required |  |
| `result` | `string` | Optional `flags.0` |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.getBotWidgetQueryAnswer`](../../method/messages.getBotWidgetQueryAnswer/README.md) , [`messages.setBotCallbackAnswer`](../../method/messages.setBotCallbackAnswer/README.md) , [`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.setBotPrecheckoutResults`](../../method/messages.setBotPrecheckoutResults/README.md) , [`messages.setBotShippingResults`](../../method/messages.setBotShippingResults/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`messages.setBotGuestChatResult`](../../method/messages.setBotGuestChatResult/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
