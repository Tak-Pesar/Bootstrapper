[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotInlineMessageWidgetId

# inputBotInlineMessageWidgetId

```tl
inputBotInlineMessageWidgetId#fe8b792b flags:# invert_media:flags.3?true widget_id:long chat_data:flags.0?string reply_markup:flags.1?ReplyMarkup message:string entities:flags.2?Vector<MessageEntity> = InputBotInlineMessage;
```

* ID : `#fe8b792b`
* Schema : API , Layer 233
* Added : [Layer 233](../../layer/233/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotInlineMessageWidgetId/](https://tl.liveproto.dev/constructor/inputBotInlineMessageWidgetId/)
* Telegram docs : [core.telegram.org/constructor/inputBotInlineMessageWidgetId](https://core.telegram.org/constructor/inputBotInlineMessageWidgetId)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `invert_media` | `true` | Flag `flags.3` |  |
| `widget_id` | `long` | Required |  |
| `chat_data` | `string` | Optional `flags.0` |  |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.1` |  |
| `message` | `string` | Required |  |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.2` |  |

## Type

[`InputBotInlineMessage`](../../type/InputBotInlineMessage/README.md)

Other constructors of this type : [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputBotInlineMessageMediaWebPage`](../../constructor/inputBotInlineMessageMediaWebPage/README.md) , [`inputBotInlineMessageRichMessage`](../../constructor/inputBotInlineMessageRichMessage/README.md) , [`inputBotInlineMessageWidget`](../../constructor/inputBotInlineMessageWidget/README.md)

## Related

[`inputBotInlineMessageID`](../../constructor/inputBotInlineMessageID/README.md) , [`inputBotInlineMessageWidget`](../../constructor/inputBotInlineMessageWidget/README.md) , [`inputBotInlineMessageID64`](../../constructor/inputBotInlineMessageID64/README.md) , [`botInlineMessageWidget`](../../constructor/botInlineMessageWidget/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
