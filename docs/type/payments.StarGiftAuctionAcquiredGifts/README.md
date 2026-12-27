[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / StarGiftAuctionAcquiredGifts

# payments.StarGiftAuctionAcquiredGifts

Describes all the gifts that the current user won in an auction

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.StarGiftAuctionAcquiredGifts/](https://tl.liveproto.dev/type/payments.StarGiftAuctionAcquiredGifts/)
* Telegram docs : [core.telegram.org/type/payments.StarGiftAuctionAcquiredGifts](https://core.telegram.org/type/payments.StarGiftAuctionAcquiredGifts)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.starGiftAuctionAcquiredGifts`](../../constructor/payments.starGiftAuctionAcquiredGifts/README.md) | `#7d5bd1f0` | Describes all the gifts that the current user won in an auction |

## Signature

```tl
payments.starGiftAuctionAcquiredGifts#7d5bd1f0 gifts:Vector<StarGiftAuctionAcquiredGift> users:Vector<User> chats:Vector<Chat> = payments.StarGiftAuctionAcquiredGifts;
```

## Used by

### Returned by 1

[`payments.getStarGiftAuctionAcquiredGifts`](../../method/payments.getStarGiftAuctionAcquiredGifts/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
