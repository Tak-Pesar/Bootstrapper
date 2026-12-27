[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputInvoiceStarGiftUpgrade

# inputInvoiceStarGiftUpgrade

Used to pay to upgrade a Gift to a collectible gift, see the collectible gifts documentation for more info on the full flow

```tl
inputInvoiceStarGiftUpgrade#4d818d5d flags:# keep_original_details:flags.0?true stargift:InputSavedStarGift = InputInvoice;
```

* ID : `#4d818d5d`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputInvoiceStarGiftUpgrade/](https://tl.liveproto.dev/constructor/inputInvoiceStarGiftUpgrade/)
* Telegram docs : [core.telegram.org/constructor/inputInvoiceStarGiftUpgrade](https://core.telegram.org/constructor/inputInvoiceStarGiftUpgrade)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `keep_original_details` | `true` | Flag `flags.0` | Set this flag to keep the original gift text, sender and receiver in the upgraded gift as a [starGiftAttributeOriginalDetails](../../constructor/starGiftAttributeOriginalDetails/README.md) attribute |
| `stargift` | [`InputSavedStarGift`](../../type/InputSavedStarGift/README.md) | Required | The identifier of the received gift to upgrade |

## Type

[`InputInvoice`](../../type/InputInvoice/README.md)

Other constructors of this type : [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputInvoiceSlug`](../../constructor/inputInvoiceSlug/README.md) , [`inputInvoicePremiumGiftCode`](../../constructor/inputInvoicePremiumGiftCode/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputInvoiceChatInviteSubscription`](../../constructor/inputInvoiceChatInviteSubscription/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputInvoiceStarGiftTransfer`](../../constructor/inputInvoiceStarGiftTransfer/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputInvoiceBusinessBotTransferStars`](../../constructor/inputInvoiceBusinessBotTransferStars/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md) , [`inputInvoiceStarGiftPrepaidUpgrade`](../../constructor/inputInvoiceStarGiftPrepaidUpgrade/README.md) , [`inputInvoicePremiumAuthCode`](../../constructor/inputInvoicePremiumAuthCode/README.md) , [`inputInvoiceStarGiftDropOriginalDetails`](../../constructor/inputInvoiceStarGiftDropOriginalDetails/README.md) , [`inputInvoiceStarGiftAuctionBid`](../../constructor/inputInvoiceStarGiftAuctionBid/README.md)

## Related

[`inputInvoiceStarGiftPrepaidUpgrade`](../../constructor/inputInvoiceStarGiftPrepaidUpgrade/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md) , [`inputInvoiceStarGiftTransfer`](../../constructor/inputInvoiceStarGiftTransfer/README.md) , [`inputInvoiceStarGiftAuctionBid`](../../constructor/inputInvoiceStarGiftAuctionBid/README.md) , [`inputInvoiceStarGiftDropOriginalDetails`](../../constructor/inputInvoiceStarGiftDropOriginalDetails/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
