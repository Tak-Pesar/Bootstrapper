[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ReplyMarkup

# ReplyMarkup

Reply markup for bot and inline keyboards

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ReplyMarkup/](https://tl.liveproto.dev/type/ReplyMarkup/)
* Telegram docs : [core.telegram.org/type/ReplyMarkup](https://core.telegram.org/type/ReplyMarkup)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`replyKeyboardHide`](../../constructor/replyKeyboardHide/README.md) | `#a03e5b85` | Hide sent reply keyboard |
| [`replyKeyboardForceReply`](../../constructor/replyKeyboardForceReply/README.md) | `#86b40b08` | Force the user to send a reply |
| [`replyKeyboardMarkup`](../../constructor/replyKeyboardMarkup/README.md) | `#85dd99d1` | Represents a reply keyboard |
| [`replyInlineMarkup`](../../constructor/replyInlineMarkup/README.md) | `#b2b15770` | Represents an inline keyboard |

## Signature

```tl
replyKeyboardHide#a03e5b85 flags:# selective:flags.2?true = ReplyMarkup;
replyKeyboardForceReply#86b40b08 flags:# single_use:flags.1?true selective:flags.2?true placeholder:flags.3?string = ReplyMarkup;
replyKeyboardMarkup#85dd99d1 flags:# resize:flags.0?true single_use:flags.1?true selective:flags.2?true persistent:flags.4?true force_reply:flags.5?true rows:Vector<KeyboardButtonRow> placeholder:flags.3?string = ReplyMarkup;
replyInlineMarkup#b2b15770 flags:# force_reply:flags.5?true rows:Vector<KeyboardInlineButtonRow> = ReplyMarkup;
```

## Used by

### Accepted by 6

[`ephemeral.editMessage`](../../method/ephemeral.editMessage/README.md) , [`ephemeral.sendMessage`](../../method/ephemeral.sendMessage/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md)

### Contained in 22

[`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`botInlineMessageMediaWebPage`](../../constructor/botInlineMessageMediaWebPage/README.md) , [`botInlineMessageRichMessage`](../../constructor/botInlineMessageRichMessage/README.md) , [`botInlineMessageText`](../../constructor/botInlineMessageText/README.md) , [`botInlineMessageWidget`](../../constructor/botInlineMessageWidget/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md) , [`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputBotInlineMessageMediaWebPage`](../../constructor/inputBotInlineMessageMediaWebPage/README.md) , [`inputBotInlineMessageRichMessage`](../../constructor/inputBotInlineMessageRichMessage/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md) , [`inputBotInlineMessageWidget`](../../constructor/inputBotInlineMessageWidget/README.md) , [`inputBotInlineMessageWidgetId`](../../constructor/inputBotInlineMessageWidgetId/README.md) , [`message`](../../constructor/message/README.md)

## Layer history

* [Layer 31](../../layer/31/README.md) : Added
