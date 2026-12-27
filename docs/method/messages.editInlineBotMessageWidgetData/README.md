[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editInlineBotMessageWidgetData

# messages.editInlineBotMessageWidgetData

```tl
messages.editInlineBotMessageWidgetData#6396ce2b flags:# id:InputBotInlineMessageID public_data:flags.0?string chat_data:flags.1?string = Bool;
```

* ID : `#6396ce2b`
* Schema : API , Layer 233
* Added : [Layer 233](../../layer/233/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editInlineBotMessageWidgetData/](https://tl.liveproto.dev/method/messages.editInlineBotMessageWidgetData/)
* Telegram docs : [core.telegram.org/method/messages.editInlineBotMessageWidgetData](https://core.telegram.org/method/messages.editInlineBotMessageWidgetData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `id` | [`InputBotInlineMessageID`](../../type/InputBotInlineMessageID/README.md) | Required |  |
| `public_data` | `string` | Optional `flags.0` |  |
| `chat_data` | `string` | Optional `flags.1` |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.editMessageWidgetData`](../../method/messages.editMessageWidgetData/README.md) , [`messages.editWidgetData`](../../method/messages.editWidgetData/README.md) , [`messages.getMessageEditData`](../../method/messages.getMessageEditData/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.getPreparedInlineMessage`](../../method/messages.getPreparedInlineMessage/README.md) , [`messages.getWidgetPublicData`](../../method/messages.getWidgetPublicData/README.md) , [`messages.savePreparedInlineMessage`](../../method/messages.savePreparedInlineMessage/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
