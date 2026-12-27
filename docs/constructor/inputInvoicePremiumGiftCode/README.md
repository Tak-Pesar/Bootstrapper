[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputInvoicePremiumGiftCode

# inputInvoicePremiumGiftCode

Used if the user wishes to start a channel/supergroup giveaway or send some giftcodes to members of a channel/supergroup, in exchange for boosts

```tl
inputInvoicePremiumGiftCode#98986c0d purpose:InputStorePaymentPurpose option:PremiumGiftCodeOption = InputInvoice;
```

* ID : `#98986c0d`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputInvoicePremiumGiftCode/](https://tl.liveproto.dev/constructor/inputInvoicePremiumGiftCode/)
* Telegram docs : [core.telegram.org/constructor/inputInvoicePremiumGiftCode](https://core.telegram.org/constructor/inputInvoicePremiumGiftCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `purpose` | [`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md) | Required | Should be populated with [inputStorePaymentPremiumGiveaway](../../constructor/inputStorePaymentPremiumGiveaway/README.md) for giveaways and [inputStorePaymentPremiumGiftCode](../../constructor/inputStorePaymentPremiumGiftCode/README.md) for gifts |
| `option` | [`PremiumGiftCodeOption`](../../type/PremiumGiftCodeOption/README.md) | Required | Should be populated with one of the giveaway options returned by [payments.getPremiumGiftCodeOptions](../../method/payments.getPremiumGiftCodeOptions/README.md), see the giveaways documentation for more info |

## Type

[`InputInvoice`](../../type/InputInvoice/README.md)

Other constructors of this type : [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputInvoiceSlug`](../../constructor/inputInvoiceSlug/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputInvoiceChatInviteSubscription`](../../constructor/inputInvoiceChatInviteSubscription/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputInvoiceStarGiftUpgrade`](../../constructor/inputInvoiceStarGiftUpgrade/README.md) , [`inputInvoiceStarGiftTransfer`](../../constructor/inputInvoiceStarGiftTransfer/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputInvoiceBusinessBotTransferStars`](../../constructor/inputInvoiceBusinessBotTransferStars/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md) , [`inputInvoiceStarGiftPrepaidUpgrade`](../../constructor/inputInvoiceStarGiftPrepaidUpgrade/README.md) , [`inputInvoicePremiumAuthCode`](../../constructor/inputInvoicePremiumAuthCode/README.md) , [`inputInvoiceStarGiftDropOriginalDetails`](../../constructor/inputInvoiceStarGiftDropOriginalDetails/README.md) , [`inputInvoiceStarGiftAuctionBid`](../../constructor/inputInvoiceStarGiftAuctionBid/README.md)

## Related

[`inputInvoicePremiumAuthCode`](../../constructor/inputInvoicePremiumAuthCode/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`premiumGiftCodeOption`](../../constructor/premiumGiftCodeOption/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md) , [`inputInvoiceStarGiftTransfer`](../../constructor/inputInvoiceStarGiftTransfer/README.md) , [`inputInvoiceStarGiftUpgrade`](../../constructor/inputInvoiceStarGiftUpgrade/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
