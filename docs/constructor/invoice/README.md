[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / invoice

# invoice

Invoice

```tl
invoice#49ee584 flags:# test:flags.0?true name_requested:flags.1?true phone_requested:flags.2?true email_requested:flags.3?true shipping_address_requested:flags.4?true flexible:flags.5?true phone_to_provider:flags.6?true email_to_provider:flags.7?true recurring:flags.9?true currency:string prices:Vector<LabeledPrice> max_tip_amount:flags.8?long suggested_tip_amounts:flags.8?Vector<long> terms_url:flags.10?string subscription_period:flags.11?int = Invoice;
```

* ID : `#049ee584`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/invoice/](https://tl.liveproto.dev/constructor/invoice/)
* Telegram docs : [core.telegram.org/constructor/invoice](https://core.telegram.org/constructor/invoice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `test` | `true` | Flag `flags.0` | Test invoice |
| `name_requested` | `true` | Flag `flags.1` | Set this flag if you require the user's full name to complete the order |
| `phone_requested` | `true` | Flag `flags.2` | Set this flag if you require the user's phone number to complete the order |
| `email_requested` | `true` | Flag `flags.3` | Set this flag if you require the user's email address to complete the order |
| `shipping_address_requested` | `true` | Flag `flags.4` | Set this flag if you require the user's shipping address to complete the order |
| `flexible` | `true` | Flag `flags.5` | Set this flag if the final price depends on the shipping method |
| `phone_to_provider` | `true` | Flag `flags.6` | Set this flag if user's phone number should be sent to provider |
| `email_to_provider` | `true` | Flag `flags.7` | Set this flag if user's email address should be sent to provider |
| `recurring` | `true` | Flag `flags.9` | Whether this is a recurring payment |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code, or XTR for Telegram Stars |
| `prices` | `Vector<`[`LabeledPrice`](../../type/LabeledPrice/README.md)`>` | Required | Price breakdown, a list of components (e.g. product price, tax, discount, delivery cost, delivery tax, bonus, etc.) |
| `max_tip_amount` | `long` | Optional `flags.8` | The maximum accepted amount for tips in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |
| `suggested_tip_amounts` | `Vector<long>` | Optional `flags.8` | A vector of suggested amounts of tips in the smallest units of the currency (integer, not float/double). At most 4 suggested tip amounts can be specified. The suggested tip amounts must be positive, passed in a strictly increased order and must not exceed max\_tip\_amount |
| `terms_url` | `string` | Optional `flags.10` | Terms of service URL |
| `subscription_period` | `int` | Optional `flags.11` | The number of seconds between consecutive Telegram Star debiting for bot subscription invoices |

## Type

[`Invoice`](../../type/Invoice/README.md)

## Related

[`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputInvoiceSlug`](../../constructor/inputInvoiceSlug/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`inputInvoiceChatInviteSubscription`](../../constructor/inputInvoiceChatInviteSubscription/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 73](../../layer/73/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
