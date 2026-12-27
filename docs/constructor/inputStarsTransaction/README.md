[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputStarsTransaction

# inputStarsTransaction

Used to fetch info about a Telegram Star transaction

```tl
inputStarsTransaction#206ae6d1 flags:# refund:flags.0?true id:string = InputStarsTransaction;
```

* ID : `#206ae6d1`
* Schema : API , Layer 233
* Added : [Layer 183](../../layer/183/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputStarsTransaction/](https://tl.liveproto.dev/constructor/inputStarsTransaction/)
* Telegram docs : [core.telegram.org/constructor/inputStarsTransaction](https://core.telegram.org/constructor/inputStarsTransaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `refund` | `true` | Flag `flags.0` | If set, fetches info about the refund transaction for this transaction |
| `id` | `string` | Required | Transaction ID |

## Type

[`InputStarsTransaction`](../../type/InputStarsTransaction/README.md)

## Related

[`starsTransaction`](../../constructor/starsTransaction/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`starsTransactionPeer`](../../constructor/starsTransactionPeer/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`starsTransactionPeerAds`](../../constructor/starsTransactionPeerAds/README.md) , [`starsTransactionPeerAPI`](../../constructor/starsTransactionPeerAPI/README.md) , [`starsTransactionPeerFragment`](../../constructor/starsTransactionPeerFragment/README.md)

## Layer history

* [Layer 183](../../layer/183/README.md) : Added
