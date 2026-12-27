[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarGiftAuctionUserState

# StarGiftAuctionUserState

Contains information about the current user's state in an auction

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarGiftAuctionUserState/](https://tl.liveproto.dev/type/StarGiftAuctionUserState/)
* Telegram docs : [core.telegram.org/type/StarGiftAuctionUserState](https://core.telegram.org/type/StarGiftAuctionUserState)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starGiftAuctionUserState`](../../constructor/starGiftAuctionUserState/README.md) | `#2eeed1c4` | Contains information about the current user's state in an auction |

## Signature

```tl
starGiftAuctionUserState#2eeed1c4 flags:# returned:flags.1?true bid_amount:flags.0?long bid_date:flags.0?int min_bid_amount:flags.0?long bid_peer:flags.0?Peer acquired_count:int = StarGiftAuctionUserState;
```

## Used by

### Contained in 3

[`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md) , [`starGiftActiveAuctionState`](../../constructor/starGiftActiveAuctionState/README.md) , [`updateStarGiftAuctionUserState`](../../constructor/updateStarGiftAuctionUserState/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
