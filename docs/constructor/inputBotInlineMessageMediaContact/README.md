[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotInlineMessageMediaContact

# inputBotInlineMessageMediaContact

A contact

```tl
inputBotInlineMessageMediaContact#a6edbffd flags:# phone_number:string first_name:string last_name:string vcard:string reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
```

* ID : `#a6edbffd`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotInlineMessageMediaContact/](https://tl.liveproto.dev/constructor/inputBotInlineMessageMediaContact/)
* Telegram docs : [core.telegram.org/constructor/inputBotInlineMessageMediaContact](https://core.telegram.org/constructor/inputBotInlineMessageMediaContact)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `phone_number` | `string` | Required | Phone number |
| `first_name` | `string` | Required | First name |
| `last_name` | `string` | Required | Last name |
| `vcard` | `string` | Required | VCard info |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` | Inline keyboard |

## Type

[`InputBotInlineMessage`](../../type/InputBotInlineMessage/README.md)

Other constructors of this type : [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputBotInlineMessageMediaWebPage`](../../constructor/inputBotInlineMessageMediaWebPage/README.md) , [`inputBotInlineMessageRichMessage`](../../constructor/inputBotInlineMessageRichMessage/README.md) , [`inputBotInlineMessageWidget`](../../constructor/inputBotInlineMessageWidget/README.md) , [`inputBotInlineMessageWidgetId`](../../constructor/inputBotInlineMessageWidgetId/README.md)

## Related

[`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md) , [`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputBotInlineMessageMediaWebPage`](../../constructor/inputBotInlineMessageMediaWebPage/README.md) , [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md)

## Layer history

* [Layer 82](../../layer/82/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Added
