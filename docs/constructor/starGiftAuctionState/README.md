[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftAuctionState

# starGiftAuctionState

Represents an active or pending auction

```tl
starGiftAuctionState#771a4e66 version:int start_date:int end_date:int min_bid_amount:long bid_levels:Vector<AuctionBidLevel> top_bidders:Vector<long> next_round_at:int last_gift_num:int gifts_left:int current_round:int total_rounds:int rounds:Vector<StarGiftAuctionRound> = StarGiftAuctionState;
```

* ID : `#771a4e66`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftAuctionState/](https://tl.liveproto.dev/constructor/starGiftAuctionState/)
* Telegram docs : [core.telegram.org/constructor/starGiftAuctionState](https://core.telegram.org/constructor/starGiftAuctionState)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `version` | `int` | Required | Only apply incoming starGiftAuctionState constructors if the received version is bigger than the locally cached version |
| `start_date` | `int` | Required | UNIX timestamp indicating when the auction will start (or when it started, if it's in the past) |
| `end_date` | `int` | Required | UNIX timestamp indicating when the auction will end |
| `min_bid_amount` | `long` | Required | Minumum allowed bid amount in Telegram Stars: only applicable if the user hasn't made a bid yet, otherwise must be overridden to the value of [starGiftAuctionUserState](../../constructor/starGiftAuctionUserState/README.md).min\_bid\_amount (which will be set if and only if the user already made a bid to this auction) |
| `bid_levels` | `Vector<`[`AuctionBidLevel`](../../type/AuctionBidLevel/README.md)`>` | Required | Contains a sparse list of bids starting from the top bids, a more detailed description is available in the docs |
| `top_bidders` | `Vector<long>` | Required | User IDs of the top 3 bidders (the user constructors will be returned as min constructors in the containing object) |
| `next_round_at` | `int` | Required | UNIX timestamp indicating when the current auction round will end, distributing [starGift](../../constructor/starGift/README.md).gifts\_per\_round gifts to the top [starGift](../../constructor/starGift/README.md).gifts\_per\_round bidders |
| `last_gift_num` | `int` | Required | The number of gifts that were distributed in the previous round (also used to compute the approximated index of the gift that the current user will receive, last\_gift\_num + approx\_pos, see here for more info) |
| `gifts_left` | `int` | Required | The remaining number of gifts that are yet to be distributed |
| `current_round` | `int` | Required | The current round number (starting from 1) |
| `total_rounds` | `int` | Required | The total number of rounds in this auction |
| `rounds` | `Vector<`[`StarGiftAuctionRound`](../../type/StarGiftAuctionRound/README.md)`>` | Required | Detailed round information |

## Type

[`StarGiftAuctionState`](../../type/StarGiftAuctionState/README.md)

Other constructors of this type : [`starGiftAuctionStateNotModified`](../../constructor/starGiftAuctionStateNotModified/README.md) , [`starGiftAuctionStateFinished`](../../constructor/starGiftAuctionStateFinished/README.md)

## Related

[`starGiftActiveAuctionState`](../../constructor/starGiftActiveAuctionState/README.md) , [`starGiftAuctionStateFinished`](../../constructor/starGiftAuctionStateFinished/README.md) , [`starGiftAuctionUserState`](../../constructor/starGiftAuctionUserState/README.md) , [`updateStarGiftAuctionState`](../../constructor/updateStarGiftAuctionState/README.md) , [`starGiftAuctionStateNotModified`](../../constructor/starGiftAuctionStateNotModified/README.md) , [`updateStarGiftAuctionUserState`](../../constructor/updateStarGiftAuctionUserState/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`starGiftAuctionRound`](../../constructor/starGiftAuctionRound/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Changed
* [Layer 218](../../layer/218/README.md) : Added
