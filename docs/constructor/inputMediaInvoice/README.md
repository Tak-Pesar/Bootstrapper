[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMediaInvoice

# inputMediaInvoice

Generated invoice of a bot payment

```tl
inputMediaInvoice#405fef0d flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:flags.3?string provider_data:DataJSON start_param:flags.1?string extended_media:flags.2?InputMedia = InputMedia;
```

* ID : `#405fef0d`
* Schema : API , Layer 233
* Added : [Layer 64](../../layer/64/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMediaInvoice/](https://tl.liveproto.dev/constructor/inputMediaInvoice/)
* Telegram docs : [core.telegram.org/constructor/inputMediaInvoice](https://core.telegram.org/constructor/inputMediaInvoice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `title` | `string` | Required | Product name, 1-32 characters |
| `description` | `string` | Required | Product description, 1-255 characters |
| `photo` | [`InputWebDocument`](../../type/InputWebDocument/README.md) | Optional `flags.0` | URL of the product photo for the invoice. Can be a photo of the goods or a marketing image for a service. People like it better when they see what they are paying for |
| `invoice` | [`Invoice`](../../type/Invoice/README.md) | Required | The actual invoice |
| `payload` | `bytes` | Required | Bot-defined invoice payload, 1-128 bytes. This will not be displayed to the user, use for your internal processes |
| `provider` | `string` | Optional `flags.3` | Payments provider token, obtained via Botfather |
| `provider_data` | [`DataJSON`](../../type/DataJSON/README.md) | Required | JSON-encoded data about the invoice, which will be shared with the payment provider. A detailed description of required fields should be provided by the payment provider |
| `start_param` | `string` | Optional `flags.1` | Unique bot deep links start parameter. If present, forwarded copies of the sent message will have a URL button with a deep link to the bot (instead of a Pay button), with the value used as the start parameter. If absent, forwarded copies of the sent message will have a Pay button, allowing multiple users to pay directly from the forwarded message, using the same invoice |
| `extended_media` | [`InputMedia`](../../type/InputMedia/README.md) | Optional `flags.2` | Deprecated |

## Type

[`InputMedia`](../../type/InputMedia/README.md)

Other constructors of this type : [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaStory`](../../constructor/inputMediaStory/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`inputMediaPaidMedia`](../../constructor/inputMediaPaidMedia/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`inputMediaStakeDice`](../../constructor/inputMediaStakeDice/README.md) , [`inputMediaWidget`](../../constructor/inputMediaWidget/README.md) , [`inputMediaWidgetId`](../../constructor/inputMediaWidgetId/README.md)

## Related

[`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputInvoiceSlug`](../../constructor/inputInvoiceSlug/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Changed
* [Layer 146](../../layer/146/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 73](../../layer/73/README.md) : Changed
* [Layer 64](../../layer/64/README.md) : Added
