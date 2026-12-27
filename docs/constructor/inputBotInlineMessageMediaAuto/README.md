[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotInlineMessageMediaAuto

# inputBotInlineMessageMediaAuto

A media

```tl
inputBotInlineMessageMediaAuto#3380c786 flags:# invert_media:flags.3?true message:string entities:flags.1?Vector<MessageEntity> reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
```

* ID : `#3380c786`
* Schema : API , Layer 233
* Added : [Layer 45](../../layer/45/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotInlineMessageMediaAuto/](https://tl.liveproto.dev/constructor/inputBotInlineMessageMediaAuto/)
* Telegram docs : [core.telegram.org/constructor/inputBotInlineMessageMediaAuto](https://core.telegram.org/constructor/inputBotInlineMessageMediaAuto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `invert_media` | `true` | Flag `flags.3` | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| `message` | `string` | Required | Caption |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` | Message entities for styled text |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` | Inline keyboard |

## Type

[`InputBotInlineMessage`](../../type/InputBotInlineMessage/README.md)

Other constructors of this type : [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputBotInlineMessageMediaWebPage`](../../constructor/inputBotInlineMessageMediaWebPage/README.md) , [`inputBotInlineMessageRichMessage`](../../constructor/inputBotInlineMessageRichMessage/README.md) , [`inputBotInlineMessageWidget`](../../constructor/inputBotInlineMessageWidget/README.md) , [`inputBotInlineMessageWidgetId`](../../constructor/inputBotInlineMessageWidgetId/README.md)

## Related

[`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md) , [`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputBotInlineMessageMediaWebPage`](../../constructor/inputBotInlineMessageMediaWebPage/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Changed
* [Layer 45](../../layer/45/README.md) : Added
