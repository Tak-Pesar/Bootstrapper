[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getCraftStarGifts

# payments.getCraftStarGifts

Obtain owned collectible gifts of a specific type that can be used for crafting

```tl
payments.getCraftStarGifts#fd05dd00 gift_id:long offset:string limit:int = payments.SavedStarGifts;
```

* ID : `#fd05dd00`
* Schema : API , Layer 233
* Added : [Layer 222](../../layer/222/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getCraftStarGifts/](https://tl.liveproto.dev/method/payments.getCraftStarGifts/)
* Telegram docs : [core.telegram.org/method/payments.getCraftStarGifts](https://core.telegram.org/method/payments.getCraftStarGifts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `gift_id` | `long` | Required | Identifier of the base gift type, equal to [starGiftUnique](../../constructor/starGiftUnique/README.md).gift\_id of the first selected gift |
| `offset` | `string` | Required | Offset for pagination |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`payments.SavedStarGifts`](../../type/payments.SavedStarGifts/README.md)

Constructors that can be returned : [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STARGIFT_INVALID` | The passed gift is invalid |

## Related

[`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.getStarsGiftOptions`](../../method/payments.getStarsGiftOptions/README.md) , [`payments.getUniqueStarGift`](../../method/payments.getUniqueStarGift/README.md)

## Layer history

* [Layer 222](../../layer/222/README.md) : Added
