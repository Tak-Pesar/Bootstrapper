[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / auctionBidLevel

# auctionBidLevel

Describes a bid in an auction

```tl
auctionBidLevel#310240cc pos:int amount:long date:int = AuctionBidLevel;
```

* ID : `#310240cc`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auctionBidLevel/](https://tl.liveproto.dev/constructor/auctionBidLevel/)
* Telegram docs : [core.telegram.org/constructor/auctionBidLevel](https://core.telegram.org/constructor/auctionBidLevel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `pos` | `int` | Required | Position of the bid |
| `amount` | `long` | Required | Amount of the bid in Telegram Stars |
| `date` | `int` | Required | Date when the bid was placed |

## Type

[`AuctionBidLevel`](../../type/AuctionBidLevel/README.md)

## Related

[`inputInvoiceStarGiftAuctionBid`](../../constructor/inputInvoiceStarGiftAuctionBid/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`starGiftAuctionRound`](../../constructor/starGiftAuctionRound/README.md) , [`starGiftAuctionState`](../../constructor/starGiftAuctionState/README.md) , [`inputStarGiftAuctionSlug`](../../constructor/inputStarGiftAuctionSlug/README.md) , [`starGiftActiveAuctionState`](../../constructor/starGiftActiveAuctionState/README.md) , [`starGiftAuctionAcquiredGift`](../../constructor/starGiftAuctionAcquiredGift/README.md) , [`starGiftAuctionRoundExtendable`](../../constructor/starGiftAuctionRoundExtendable/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
