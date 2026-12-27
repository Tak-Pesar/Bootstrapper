[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarGiftAuctionState

# payments.getStarGiftAuctionState

Returns info about a collectible gift auction ; also subscribes the user to auction updates, see here for more info on the full flow

```tl
payments.getStarGiftAuctionState#5c9ff4d6 auction:InputStarGiftAuction version:int = payments.StarGiftAuctionState;
```

* ID : `#5c9ff4d6`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarGiftAuctionState/](https://tl.liveproto.dev/method/payments.getStarGiftAuctionState/)
* Telegram docs : [core.telegram.org/method/payments.getStarGiftAuctionState](https://core.telegram.org/method/payments.getStarGiftAuctionState)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `auction` | [`InputStarGiftAuction`](../../type/InputStarGiftAuction/README.md) | Required | Either the ID of the gift linked to the auction, or an auction deep link slug |
| `version` | `int` | Required | Initially 0, then set to the returned [starGiftAuctionState](../../constructor/starGiftAuctionState/README.md).version, to avoid refetching results if they haven't changed |

## Result

[`payments.StarGiftAuctionState`](../../type/payments.StarGiftAuctionState/README.md)

Constructors that can be returned : [`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STARGIFT_INVALID` | The passed gift is invalid |

## Related

[`payments.getStarGiftActiveAuctions`](../../method/payments.getStarGiftActiveAuctions/README.md) , [`payments.getStarGiftAuctionAcquiredGifts`](../../method/payments.getStarGiftAuctionAcquiredGifts/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
