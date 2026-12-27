[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputInvoiceStarGift

# inputInvoiceStarGift

Used to buy a Telegram Star Gift, see here for more info

```tl
inputInvoiceStarGift#e8625e92 flags:# hide_name:flags.0?true include_upgrade:flags.2?true peer:InputPeer gift_id:long message:flags.1?TextWithEntities = InputInvoice;
```

* ID : `#e8625e92`
* Schema : API , Layer 233
* Added : [Layer 189](../../layer/189/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputInvoiceStarGift/](https://tl.liveproto.dev/constructor/inputInvoiceStarGift/)
* Telegram docs : [core.telegram.org/constructor/inputInvoiceStarGift](https://core.telegram.org/constructor/inputInvoiceStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `hide_name` | `true` | Flag `flags.0` | If set, your name will be hidden if the destination user decides to display the gift on their profile (they will still see that you sent the gift) |
| `include_upgrade` | `true` | Flag `flags.2` | Also pay for an eventual upgrade of the gift to a collectible gift |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Receiver of the gift |
| `gift_id` | `long` | Required | Identifier of the gift, from [starGift](../../constructor/starGift/README.md).id |
| `message` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.1` | Optional message, attached with the gift. The maximum length for this field is specified in the stargifts\_message\_length\_max client configuration value |

## Type

[`InputInvoice`](../../type/InputInvoice/README.md)

Other constructors of this type : [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputInvoiceSlug`](../../constructor/inputInvoiceSlug/README.md) , [`inputInvoicePremiumGiftCode`](../../constructor/inputInvoicePremiumGiftCode/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputInvoiceChatInviteSubscription`](../../constructor/inputInvoiceChatInviteSubscription/README.md) , [`inputInvoiceStarGiftUpgrade`](../../constructor/inputInvoiceStarGiftUpgrade/README.md) , [`inputInvoiceStarGiftTransfer`](../../constructor/inputInvoiceStarGiftTransfer/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputInvoiceBusinessBotTransferStars`](../../constructor/inputInvoiceBusinessBotTransferStars/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md) , [`inputInvoiceStarGiftPrepaidUpgrade`](../../constructor/inputInvoiceStarGiftPrepaidUpgrade/README.md) , [`inputInvoicePremiumAuthCode`](../../constructor/inputInvoicePremiumAuthCode/README.md) , [`inputInvoiceStarGiftDropOriginalDetails`](../../constructor/inputInvoiceStarGiftDropOriginalDetails/README.md) , [`inputInvoiceStarGiftAuctionBid`](../../constructor/inputInvoiceStarGiftAuctionBid/README.md)

## Related

[`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md) , [`inputInvoiceStarGiftTransfer`](../../constructor/inputInvoiceStarGiftTransfer/README.md) , [`inputInvoiceStarGiftUpgrade`](../../constructor/inputInvoiceStarGiftUpgrade/README.md) , [`inputInvoiceStarGiftAuctionBid`](../../constructor/inputInvoiceStarGiftAuctionBid/README.md) , [`inputInvoiceStarGiftPrepaidUpgrade`](../../constructor/inputInvoiceStarGiftPrepaidUpgrade/README.md) , [`inputInvoiceStarGiftDropOriginalDetails`](../../constructor/inputInvoiceStarGiftDropOriginalDetails/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 189](../../layer/189/README.md) : Added
