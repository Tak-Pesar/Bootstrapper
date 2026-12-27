[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botInlineMessageMediaWebPage

# botInlineMessageMediaWebPage

Specifies options that must be used to generate the link preview for the message, or even a standalone link preview without an attached message

```tl
botInlineMessageMediaWebPage#809ad9a6 flags:# invert_media:flags.3?true force_large_media:flags.4?true force_small_media:flags.5?true manual:flags.7?true safe:flags.8?true message:string entities:flags.1?Vector<MessageEntity> url:string reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
```

* ID : `#809ad9a6`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botInlineMessageMediaWebPage/](https://tl.liveproto.dev/constructor/botInlineMessageMediaWebPage/)
* Telegram docs : [core.telegram.org/constructor/botInlineMessageMediaWebPage](https://core.telegram.org/constructor/botInlineMessageMediaWebPage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `invert_media` | `true` | Flag `flags.3` | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| `force_large_media` | `true` | Flag `flags.4` | If set, specifies that a large media preview should be used |
| `force_small_media` | `true` | Flag `flags.5` | If set, specifies that a small media preview should be used |
| `manual` | `true` | Flag `flags.7` | If set, indicates that the URL used for the webpage preview was specified manually using [inputMediaWebPage](../../constructor/inputMediaWebPage/README.md), and may not be related to any of the URLs specified in the message |
| `safe` | `true` | Flag `flags.8` | If set, the link can be opened directly without user confirmation |
| `message` | `string` | Required | The message, can be empty |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` | Message entities for styled text |
| `url` | `string` | Required | The URL to use for the link preview |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` | Reply markup for sending bot buttons |

## Type

[`BotInlineMessage`](../../type/BotInlineMessage/README.md)

Other constructors of this type : [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageText`](../../constructor/botInlineMessageText/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageRichMessage`](../../constructor/botInlineMessageRichMessage/README.md) , [`botInlineMessageWidget`](../../constructor/botInlineMessageWidget/README.md)

## Related

[`inputBotInlineMessageMediaWebPage`](../../constructor/inputBotInlineMessageMediaWebPage/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
