[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarGiftAuctionAcquiredGift

# StarGiftAuctionAcquiredGift

Describes a gift that the current user won in an auction

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarGiftAuctionAcquiredGift/](https://tl.liveproto.dev/type/StarGiftAuctionAcquiredGift/)
* Telegram docs : [core.telegram.org/type/StarGiftAuctionAcquiredGift](https://core.telegram.org/type/StarGiftAuctionAcquiredGift)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starGiftAuctionAcquiredGift`](../../constructor/starGiftAuctionAcquiredGift/README.md) | `#42b00348` | Describes a gift that the current user won in an auction |

## Signature

```tl
starGiftAuctionAcquiredGift#42b00348 flags:# name_hidden:flags.0?true peer:Peer date:int bid_amount:long round:int pos:int message:flags.1?TextWithEntities gift_num:flags.2?int = StarGiftAuctionAcquiredGift;
```

## Used by

### Contained in 1

[`payments.starGiftAuctionAcquiredGifts`](../../constructor/payments.starGiftAuctionAcquiredGifts/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
