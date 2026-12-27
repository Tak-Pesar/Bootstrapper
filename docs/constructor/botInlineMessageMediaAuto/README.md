[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botInlineMessageMediaAuto

# botInlineMessageMediaAuto

Send whatever media is attached to the [botInlineMediaResult](../../constructor/botInlineMediaResult/README.md)

```tl
botInlineMessageMediaAuto#764cf810 flags:# invert_media:flags.3?true message:string entities:flags.1?Vector<MessageEntity> reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
```

* ID : `#764cf810`
* Schema : API , Layer 233
* Added : [Layer 45](../../layer/45/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botInlineMessageMediaAuto/](https://tl.liveproto.dev/constructor/botInlineMessageMediaAuto/)
* Telegram docs : [core.telegram.org/constructor/botInlineMessageMediaAuto](https://core.telegram.org/constructor/botInlineMessageMediaAuto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `invert_media` | `true` | Flag `flags.3` | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| `message` | `string` | Required | Caption |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` | Message entities for styled text |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` | Inline keyboard |

## Type

[`BotInlineMessage`](../../type/BotInlineMessage/README.md)

Other constructors of this type : [`botInlineMessageText`](../../constructor/botInlineMessageText/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageMediaWebPage`](../../constructor/botInlineMessageMediaWebPage/README.md) , [`botInlineMessageRichMessage`](../../constructor/botInlineMessageRichMessage/README.md) , [`botInlineMessageWidget`](../../constructor/botInlineMessageWidget/README.md)

## Related

[`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`botInlineMessageMediaWebPage`](../../constructor/botInlineMessageMediaWebPage/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Changed
* [Layer 45](../../layer/45/README.md) : Added
