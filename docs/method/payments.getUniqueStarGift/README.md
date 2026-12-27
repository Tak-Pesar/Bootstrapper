[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getUniqueStarGift

# payments.getUniqueStarGift

Obtain info about a collectible gift using a slug obtained from a collectible gift link

```tl
payments.getUniqueStarGift#a1974d72 slug:string = payments.UniqueStarGift;
```

* ID : `#a1974d72`
* Schema : API , Layer 233
* Added : [Layer 197](../../layer/197/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getUniqueStarGift/](https://tl.liveproto.dev/method/payments.getUniqueStarGift/)
* Telegram docs : [core.telegram.org/method/payments.getUniqueStarGift](https://core.telegram.org/method/payments.getUniqueStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `slug` | `string` | Required | The slug |

## Result

[`payments.UniqueStarGift`](../../type/payments.UniqueStarGift/README.md)

Constructors that can be returned : [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STARGIFT_SLUG_INVALID` | The specified gift slug is invalid |

## Related

[`payments.getUniqueStarGiftValueInfo`](../../method/payments.getUniqueStarGiftValueInfo/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.getStarsGiftOptions`](../../method/payments.getStarsGiftOptions/README.md)

## Layer history

* [Layer 197](../../layer/197/README.md) : Added
