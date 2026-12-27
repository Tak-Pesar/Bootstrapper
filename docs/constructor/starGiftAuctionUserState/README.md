[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftAuctionUserState

# starGiftAuctionUserState

Contains information about the current user's state in an auction

```tl
starGiftAuctionUserState#2eeed1c4 flags:# returned:flags.1?true bid_amount:flags.0?long bid_date:flags.0?int min_bid_amount:flags.0?long bid_peer:flags.0?Peer acquired_count:int = StarGiftAuctionUserState;
```

* ID : `#2eeed1c4`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftAuctionUserState/](https://tl.liveproto.dev/constructor/starGiftAuctionUserState/)
* Telegram docs : [core.telegram.org/constructor/starGiftAuctionUserState](https://core.telegram.org/constructor/starGiftAuctionUserState)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `returned` | `true` | Flag `flags.1` | If set, the placed bid was returned to the user, because it was outbid so much that it fell out of the top [starGiftAuctionState](../../constructor/starGiftAuctionState/README.md).gifts\_left positions, meaning that even if no new bids are placed, the user will never receive any gifts, so the bid was completely removed from the auction, and in order to participate again the user must manually make a new bid |
| `bid_amount` | `long` | Optional `flags.0` | Contains the amount of the placed bid in Telegram Stars |
| `bid_date` | `int` | Optional `flags.0` | Contains a UNIX timestamp, indicating when the bid was placed |
| `min_bid_amount` | `long` | Optional `flags.0` | Contains the minumum allowed bid amount in Telegram Stars, if set overrides [starGiftAuctionState](../../constructor/starGiftAuctionState/README.md).min\_bid\_amount for the current user |
| `bid_peer` | [`Peer`](../../type/Peer/README.md) | Optional `flags.0` | Contains the peer that will receive the gift, if you end up winning this round |
| `acquired_count` | `int` | Required | Contains the number of gifts that were purchased so far in the auction by the current user |

## Type

[`StarGiftAuctionUserState`](../../type/StarGiftAuctionUserState/README.md)

## Related

[`updateStarGiftAuctionUserState`](../../constructor/updateStarGiftAuctionUserState/README.md) , [`starGiftAuctionState`](../../constructor/starGiftAuctionState/README.md) , [`starGiftActiveAuctionState`](../../constructor/starGiftActiveAuctionState/README.md) , [`starGiftAuctionStateFinished`](../../constructor/starGiftAuctionStateFinished/README.md) , [`updateStarGiftAuctionState`](../../constructor/updateStarGiftAuctionState/README.md) , [`starGiftAuctionStateNotModified`](../../constructor/starGiftAuctionStateNotModified/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`starGiftAuctionRound`](../../constructor/starGiftAuctionRound/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
