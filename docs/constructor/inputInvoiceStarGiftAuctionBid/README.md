[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputInvoiceStarGiftAuctionBid

# inputInvoiceStarGiftAuctionBid

Used to place a bid in a collectible gift auction

```tl
inputInvoiceStarGiftAuctionBid#1ecafa10 flags:# hide_name:flags.0?true update_bid:flags.2?true peer:flags.3?InputPeer gift_id:long bid_amount:long message:flags.1?TextWithEntities = InputInvoice;
```

* ID : `#1ecafa10`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputInvoiceStarGiftAuctionBid/](https://tl.liveproto.dev/constructor/inputInvoiceStarGiftAuctionBid/)
* Telegram docs : [core.telegram.org/constructor/inputInvoiceStarGiftAuctionBid](https://core.telegram.org/constructor/inputInvoiceStarGiftAuctionBid)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `hide_name` | `true` | Flag `flags.0` | If set, your name will be hidden if the destination peer decides to display the gift on their profile (they will still see that you sent the gift). Must not be set when updating an existing bid, as the value cannot be changed for existing bids |
| `update_bid` | `true` | Flag `flags.2` | Must be set when increasing an already existing bid |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.3` | Identifier of the user or channel (only if [channelFull](../../constructor/channelFull/README.md).stargifts\_available is set) that will receive the gift |
| `gift_id` | `long` | Required | Identifier of the gift, from [starGift](../../constructor/starGift/README.md).id |
| `bid_amount` | `long` | Required | Total amount of the bid in Telegram Stars |
| `message` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.1` | Optional message that will be attached with the gift if we end up winning this round: the maximum length for this field is specified in the stargifts\_message\_length\_max client configuration value . Must not be set when updating an existing bid, as the value cannot be changed for existing bids |

## Type

[`InputInvoice`](../../type/InputInvoice/README.md)

Other constructors of this type : [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputInvoiceSlug`](../../constructor/inputInvoiceSlug/README.md) , [`inputInvoicePremiumGiftCode`](../../constructor/inputInvoicePremiumGiftCode/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputInvoiceChatInviteSubscription`](../../constructor/inputInvoiceChatInviteSubscription/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputInvoiceStarGiftUpgrade`](../../constructor/inputInvoiceStarGiftUpgrade/README.md) , [`inputInvoiceStarGiftTransfer`](../../constructor/inputInvoiceStarGiftTransfer/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputInvoiceBusinessBotTransferStars`](../../constructor/inputInvoiceBusinessBotTransferStars/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md) , [`inputInvoiceStarGiftPrepaidUpgrade`](../../constructor/inputInvoiceStarGiftPrepaidUpgrade/README.md) , [`inputInvoicePremiumAuthCode`](../../constructor/inputInvoicePremiumAuthCode/README.md) , [`inputInvoiceStarGiftDropOriginalDetails`](../../constructor/inputInvoiceStarGiftDropOriginalDetails/README.md)

## Related

[`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md) , [`inputInvoiceStarGiftTransfer`](../../constructor/inputInvoiceStarGiftTransfer/README.md) , [`inputInvoiceStarGiftUpgrade`](../../constructor/inputInvoiceStarGiftUpgrade/README.md) , [`inputStarGiftAuctionSlug`](../../constructor/inputStarGiftAuctionSlug/README.md) , [`inputInvoiceStarGiftPrepaidUpgrade`](../../constructor/inputInvoiceStarGiftPrepaidUpgrade/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
