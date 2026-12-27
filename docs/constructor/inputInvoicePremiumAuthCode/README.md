[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputInvoicePremiumAuthCode

# inputInvoicePremiumAuthCode

Used to pay for login codes, in case of high cost of SMS verification codes for the user's country/provider, see here for more info

```tl
inputInvoicePremiumAuthCode#3e77f614 purpose:InputStorePaymentPurpose = InputInvoice;
```

* ID : `#3e77f614`
* Schema : API , Layer 233
* Added : [Layer 215](../../layer/215/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputInvoicePremiumAuthCode/](https://tl.liveproto.dev/constructor/inputInvoicePremiumAuthCode/)
* Telegram docs : [core.telegram.org/constructor/inputInvoicePremiumAuthCode](https://core.telegram.org/constructor/inputInvoicePremiumAuthCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `purpose` | [`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md) | Required | Must contain an [inputStorePaymentAuthCode](../../constructor/inputStorePaymentAuthCode/README.md) |

## Type

[`InputInvoice`](../../type/InputInvoice/README.md)

Other constructors of this type : [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputInvoiceSlug`](../../constructor/inputInvoiceSlug/README.md) , [`inputInvoicePremiumGiftCode`](../../constructor/inputInvoicePremiumGiftCode/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputInvoiceChatInviteSubscription`](../../constructor/inputInvoiceChatInviteSubscription/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputInvoiceStarGiftUpgrade`](../../constructor/inputInvoiceStarGiftUpgrade/README.md) , [`inputInvoiceStarGiftTransfer`](../../constructor/inputInvoiceStarGiftTransfer/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputInvoiceBusinessBotTransferStars`](../../constructor/inputInvoiceBusinessBotTransferStars/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md) , [`inputInvoiceStarGiftPrepaidUpgrade`](../../constructor/inputInvoiceStarGiftPrepaidUpgrade/README.md) , [`inputInvoiceStarGiftDropOriginalDetails`](../../constructor/inputInvoiceStarGiftDropOriginalDetails/README.md) , [`inputInvoiceStarGiftAuctionBid`](../../constructor/inputInvoiceStarGiftAuctionBid/README.md)

## Related

[`inputInvoicePremiumGiftCode`](../../constructor/inputInvoicePremiumGiftCode/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputStorePaymentAuthCode`](../../constructor/inputStorePaymentAuthCode/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputInvoiceSlug`](../../constructor/inputInvoiceSlug/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md)

## Layer history

* [Layer 215](../../layer/215/README.md) : Added
