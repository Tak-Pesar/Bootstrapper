[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarGiftAuctionState

# StarGiftAuctionState

State of a collectible gift auction : active/pending, finished, or unchanged with respect to a locally cached version

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarGiftAuctionState/](https://tl.liveproto.dev/type/StarGiftAuctionState/)
* Telegram docs : [core.telegram.org/type/StarGiftAuctionState](https://core.telegram.org/type/StarGiftAuctionState)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starGiftAuctionStateNotModified`](../../constructor/starGiftAuctionStateNotModified/README.md) | `#fe333952` | Returned only by auction methods (never by updates) if the passed version is equal to the remote auction .version, meaning auction information hasn't… |
| [`starGiftAuctionState`](../../constructor/starGiftAuctionState/README.md) | `#771a4e66` | Represents an active or pending auction |
| [`starGiftAuctionStateFinished`](../../constructor/starGiftAuctionStateFinished/README.md) | `#972dabbf` | Represents a finished auction |

## Signature

```tl
starGiftAuctionStateNotModified#fe333952 = StarGiftAuctionState;
starGiftAuctionState#771a4e66 version:int start_date:int end_date:int min_bid_amount:long bid_levels:Vector<AuctionBidLevel> top_bidders:Vector<long> next_round_at:int last_gift_num:int gifts_left:int current_round:int total_rounds:int rounds:Vector<StarGiftAuctionRound> = StarGiftAuctionState;
starGiftAuctionStateFinished#972dabbf flags:# start_date:int end_date:int average_price:long listed_count:flags.0?int fragment_listed_count:flags.1?int fragment_listed_url:flags.1?string = StarGiftAuctionState;
```

## Used by

### Contained in 3

[`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md) , [`starGiftActiveAuctionState`](../../constructor/starGiftActiveAuctionState/README.md) , [`updateStarGiftAuctionState`](../../constructor/updateStarGiftAuctionState/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
