[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WebDocument

# WebDocument

Remote document

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WebDocument/](https://tl.liveproto.dev/type/WebDocument/)
* Telegram docs : [core.telegram.org/type/WebDocument](https://core.telegram.org/type/WebDocument)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`webDocument`](../../constructor/webDocument/README.md) | `#1c570ed1` | Remote document |
| [`webDocumentNoProxy`](../../constructor/webDocumentNoProxy/README.md) | `#f9c8bcc6` | Remote document that can be downloaded without proxying through telegram |

## Signature

```tl
webDocument#1c570ed1 url:string access_hash:long size:int mime_type:string attributes:Vector<DocumentAttribute> = WebDocument;
webDocumentNoProxy#f9c8bcc6 url:string size:int mime_type:string attributes:Vector<DocumentAttribute> = WebDocument;
```

## Used by

### Contained in 11

[`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) , [`starsSubscription`](../../constructor/starsSubscription/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md) , [`tonConnectManifest`](../../constructor/tonConnectManifest/README.md) , [`wallet.nftItem`](../../constructor/wallet.nftItem/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
