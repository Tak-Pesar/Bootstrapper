[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputStarGiftAuction

# InputStarGiftAuction

Identifies a collectible gift auction , either by the ID of the linked collectible gift or by an auction deep link slug

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputStarGiftAuction/](https://tl.liveproto.dev/type/InputStarGiftAuction/)
* Telegram docs : [core.telegram.org/type/InputStarGiftAuction](https://core.telegram.org/type/InputStarGiftAuction)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) | `#02e16c98` | Used to fetch auctions using the ID of the linked collectible gift |
| [`inputStarGiftAuctionSlug`](../../constructor/inputStarGiftAuctionSlug/README.md) | `#7ab58308` | Used to fetch auctions using the slug of an auction deep link |

## Signature

```tl
inputStarGiftAuction#2e16c98 gift_id:long = InputStarGiftAuction;
inputStarGiftAuctionSlug#7ab58308 slug:string = InputStarGiftAuction;
```

## Used by

### Accepted by 1

[`payments.getStarGiftAuctionState`](../../method/payments.getStarGiftAuctionState/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
