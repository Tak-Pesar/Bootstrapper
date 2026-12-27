[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarGiftAuctionAcquiredGifts

# payments.getStarGiftAuctionAcquiredGifts

Fetches all the gifts that the current user won in an auction

```tl
payments.getStarGiftAuctionAcquiredGifts#6ba2cbec gift_id:long = payments.StarGiftAuctionAcquiredGifts;
```

* ID : `#6ba2cbec`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarGiftAuctionAcquiredGifts/](https://tl.liveproto.dev/method/payments.getStarGiftAuctionAcquiredGifts/)
* Telegram docs : [core.telegram.org/method/payments.getStarGiftAuctionAcquiredGifts](https://core.telegram.org/method/payments.getStarGiftAuctionAcquiredGifts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `gift_id` | `long` | Required | The gift ID linked to the auction |

## Result

[`payments.StarGiftAuctionAcquiredGifts`](../../type/payments.StarGiftAuctionAcquiredGifts/README.md)

Constructors that can be returned : [`payments.starGiftAuctionAcquiredGifts`](../../constructor/payments.starGiftAuctionAcquiredGifts/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STARGIFT_INVALID` | The passed gift is invalid |

## Related

[`payments.getStarGiftActiveAuctions`](../../method/payments.getStarGiftActiveAuctions/README.md) , [`payments.getStarGiftAuctionState`](../../method/payments.getStarGiftAuctionState/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
