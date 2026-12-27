[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageMediaInvoice

# messageMediaInvoice

Invoice

```tl
messageMediaInvoice#f6a548d3 flags:# shipping_address_requested:flags.1?true test:flags.3?true title:string description:string photo:flags.0?WebDocument receipt_msg_id:flags.2?int currency:string total_amount:long start_param:string extended_media:flags.4?MessageExtendedMedia = MessageMedia;
```

* ID : `#f6a548d3`
* Schema : API , Layer 233
* Added : [Layer 64](../../layer/64/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageMediaInvoice/](https://tl.liveproto.dev/constructor/messageMediaInvoice/)
* Telegram docs : [core.telegram.org/constructor/messageMediaInvoice](https://core.telegram.org/constructor/messageMediaInvoice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `shipping_address_requested` | `true` | Flag `flags.1` | Whether the shipping address was requested |
| `test` | `true` | Flag `flags.3` | Whether this is an example invoice |
| `title` | `string` | Required | Product name, 1-32 characters |
| `description` | `string` | Required | Product description, 1-255 characters |
| `photo` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.0` | URL of the product photo for the invoice. Can be a photo of the goods or a marketing image for a service. People like it better when they see what they are paying for |
| `receipt_msg_id` | `int` | Optional `flags.2` | Message ID of receipt: if set, clients should change the text of the first keyboardButtonBuy button always attached to the message to a localized version of the word Receipt |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code, or XTR for Telegram Stars |
| `total_amount` | `long` | Required | Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |
| `start_param` | `string` | Required | Unique bot deep-linking parameter that can be used to generate this invoice |
| `extended_media` | [`MessageExtendedMedia`](../../type/MessageExtendedMedia/README.md) | Optional `flags.4` | Deprecated |

## Type

[`MessageMedia`](../../type/MessageMedia/README.md)

Other constructors of this type : [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md) , [`messageMediaWidget`](../../constructor/messageMediaWidget/README.md)

## Related

[`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md)

## Layer history

* [Layer 146](../../layer/146/README.md) : Changed
* [Layer 64](../../layer/64/README.md) : Added
