[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botInlineMessageText

# botInlineMessageText

Send a simple text message

```tl
botInlineMessageText#8c7f65e2 flags:# no_webpage:flags.0?true invert_media:flags.3?true message:string entities:flags.1?Vector<MessageEntity> reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
```

* ID : `#8c7f65e2`
* Schema : API , Layer 233
* Added : [Layer 45](../../layer/45/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botInlineMessageText/](https://tl.liveproto.dev/constructor/botInlineMessageText/)
* Telegram docs : [core.telegram.org/constructor/botInlineMessageText](https://core.telegram.org/constructor/botInlineMessageText)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `no_webpage` | `true` | Flag `flags.0` | Disable webpage preview |
| `invert_media` | `true` | Flag `flags.3` | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| `message` | `string` | Required | The message |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` | Message entities for styled text |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` | Inline keyboard |

## Type

[`BotInlineMessage`](../../type/BotInlineMessage/README.md)

Other constructors of this type : [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageMediaWebPage`](../../constructor/botInlineMessageMediaWebPage/README.md) , [`botInlineMessageRichMessage`](../../constructor/botInlineMessageRichMessage/README.md) , [`botInlineMessageWidget`](../../constructor/botInlineMessageWidget/README.md)

## Related

[`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md) , [`botInlineMessageWidget`](../../constructor/botInlineMessageWidget/README.md) , [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`botInlineMessageRichMessage`](../../constructor/botInlineMessageRichMessage/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Changed
* [Layer 45](../../layer/45/README.md) : Added
