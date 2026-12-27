[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editInlineBotMessage

# messages.editInlineBotMessage

Edit an inline bot message

```tl
messages.editInlineBotMessage#a423bb51 flags:# no_webpage:flags.1?true invert_media:flags.16?true id:InputBotInlineMessageID message:flags.11?string media:flags.14?InputMedia reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> rich_message:flags.23?InputRichMessage = Bool;
```

* ID : `#a423bb51`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editInlineBotMessage/](https://tl.liveproto.dev/method/messages.editInlineBotMessage/)
* Telegram docs : [core.telegram.org/method/messages.editInlineBotMessage](https://core.telegram.org/method/messages.editInlineBotMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `no_webpage` | `true` | Flag `flags.1` | Disable webpage preview |
| `invert_media` | `true` | Flag `flags.16` | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| `id` | [`InputBotInlineMessageID`](../../type/InputBotInlineMessageID/README.md) | Required | Sent inline message ID |
| `message` | `string` | Optional `flags.11` | Message |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Optional `flags.14` | Media |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` | Reply markup for inline keyboards |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.3` | Message entities for styled text |
| `rich_message` | [`InputRichMessage`](../../type/InputRichMessage/README.md) | Optional `flags.23` |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BUTTON_DATA_INVALID` | The data of one or more of the buttons you provided is invalid |
| 400 | `ENTITY_BOUNDS_INVALID` | A specified entity offset or length is invalid, see here for info on how to properly compute the entity offset/length |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MESSAGE_NOT_MODIFIED` | The provided message data is identical to the previous message data, the message wasn't modified |

## Related

[`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.getPreparedInlineMessage`](../../method/messages.getPreparedInlineMessage/README.md) , [`messages.savePreparedInlineMessage`](../../method/messages.savePreparedInlineMessage/README.md) , [`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.editMessageWidgetData`](../../method/messages.editMessageWidgetData/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Changed
* [Layer 79](../../layer/79/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Added
