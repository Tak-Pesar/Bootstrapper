[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / exportInvoice

# payments.exportInvoice

Generate an invoice deep link

```tl
payments.exportInvoice#f91b065 invoice_media:InputMedia = payments.ExportedInvoice;
```

* ID : `#0f91b065`
* Schema : API , Layer 233
* Added : [Layer 142](../../layer/142/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.exportInvoice/](https://tl.liveproto.dev/method/payments.exportInvoice/)
* Telegram docs : [core.telegram.org/method/payments.exportInvoice](https://core.telegram.org/method/payments.exportInvoice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `invoice_media` | [`InputMedia`](../../type/InputMedia/README.md) | Required | Invoice |

## Result

[`payments.ExportedInvoice`](../../type/payments.ExportedInvoice/README.md)

Constructors that can be returned : [`payments.exportedInvoice`](../../constructor/payments.exportedInvoice/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `CURRENCY_TOTAL_AMOUNT_INVALID` | The total amount of all prices is invalid |
| 400 | `INVOICE_PAYLOAD_INVALID` | The specified invoice payload is invalid |
| 400 | `MEDIA_INVALID` | Media invalid |
| 400 | `PAYMENT_PROVIDER_INVALID` | The specified payment provider is invalid |
| 400 | `STARS_INVOICE_INVALID` | The specified Telegram Star invoice is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |
| 400 | `WEBDOCUMENT_MIME_INVALID` | Invalid webdocument mime type provided |
| 400 | `WEBDOCUMENT_URL_EMPTY` | The passed web document URL is empty |

## Layer history

* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 142](../../layer/142/README.md) : Added
