[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getUniqueStarGiftValueInfo

# payments.getUniqueStarGiftValueInfo

Get information about the value of a collectible gift

```tl
payments.getUniqueStarGiftValueInfo#4365af6b slug:string = payments.UniqueStarGiftValueInfo;
```

* ID : `#4365af6b`
* Schema : API , Layer 233
* Added : [Layer 212](../../layer/212/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getUniqueStarGiftValueInfo/](https://tl.liveproto.dev/method/payments.getUniqueStarGiftValueInfo/)
* Telegram docs : [core.telegram.org/method/payments.getUniqueStarGiftValueInfo](https://core.telegram.org/method/payments.getUniqueStarGiftValueInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `slug` | `string` | Required | slug from a [starGiftUnique](../../constructor/starGiftUnique/README.md) |

## Result

[`payments.UniqueStarGiftValueInfo`](../../type/payments.UniqueStarGiftValueInfo/README.md)

Constructors that can be returned : [`payments.uniqueStarGiftValueInfo`](../../constructor/payments.uniqueStarGiftValueInfo/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STARGIFT_SLUG_INVALID` | The specified gift slug is invalid |

## Related

[`payments.getUniqueStarGift`](../../method/payments.getUniqueStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.getStarsGiftOptions`](../../method/payments.getStarsGiftOptions/README.md)

## Layer history

* [Layer 212](../../layer/212/README.md) : Added
