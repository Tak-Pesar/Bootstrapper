[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarGiftActiveAuctions

# payments.getStarGiftActiveAuctions

Fetches all currently active gift auctions the user has ever bid on (including auctions where the user was outbid and their bid was returned), as long as the auction hasn't ended yet

```tl
payments.getStarGiftActiveAuctions#a5d0514d hash:long = payments.StarGiftActiveAuctions;
```

* ID : `#a5d0514d`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarGiftActiveAuctions/](https://tl.liveproto.dev/method/payments.getStarGiftActiveAuctions/)
* Telegram docs : [core.telegram.org/method/payments.getStarGiftActiveAuctions](https://core.telegram.org/method/payments.getStarGiftActiveAuctions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash generated as specified here |

## Result

[`payments.StarGiftActiveAuctions`](../../type/payments.StarGiftActiveAuctions/README.md)

Constructors that can be returned : [`payments.starGiftActiveAuctionsNotModified`](../../constructor/payments.starGiftActiveAuctionsNotModified/README.md) , [`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md)

## Related

[`payments.getStarGiftAuctionState`](../../method/payments.getStarGiftAuctionState/README.md) , [`payments.getStarGiftAuctionAcquiredGifts`](../../method/payments.getStarGiftAuctionAcquiredGifts/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
