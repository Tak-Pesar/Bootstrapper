[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Invoice

# Invoice

Invoice

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Invoice/](https://tl.liveproto.dev/type/Invoice/)
* Telegram docs : [core.telegram.org/type/Invoice](https://core.telegram.org/type/Invoice)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`invoice`](../../constructor/invoice/README.md) | `#049ee584` | Invoice |

## Signature

```tl
invoice#49ee584 flags:# test:flags.0?true name_requested:flags.1?true phone_requested:flags.2?true email_requested:flags.3?true shipping_address_requested:flags.4?true flexible:flags.5?true phone_to_provider:flags.6?true email_to_provider:flags.7?true recurring:flags.9?true currency:string prices:Vector<LabeledPrice> max_tip_amount:flags.8?long suggested_tip_amounts:flags.8?Vector<long> terms_url:flags.10?string subscription_period:flags.11?int = Invoice;
```

## Used by

### Contained in 7

[`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
