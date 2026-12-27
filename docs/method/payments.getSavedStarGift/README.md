[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getSavedStarGift

# payments.getSavedStarGift

Fetch info about specific gifts owned by a peer we control

```tl
payments.getSavedStarGift#b455a106 stargift:Vector<InputSavedStarGift> = payments.SavedStarGifts;
```

* ID : `#b455a106`
* Schema : API , Layer 233
* Added : [Layer 198](../../layer/198/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getSavedStarGift/](https://tl.liveproto.dev/method/payments.getSavedStarGift/)
* Telegram docs : [core.telegram.org/method/payments.getSavedStarGift](https://core.telegram.org/method/payments.getSavedStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stargift` | `Vector<`[`InputSavedStarGift`](../../type/InputSavedStarGift/README.md)`>` | Required | List of gifts to fetch info about |

## Result

[`payments.SavedStarGifts`](../../type/payments.SavedStarGifts/README.md)

Constructors that can be returned : [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `SAVED_ID_EMPTY` | The passed [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md).saved\_id is empty |
| 400 | `STARGIFT_OWNER_INVALID` | You cannot transfer or sell a gift owned by another user |
| 400 | `STARGIFT_SLUG_INVALID` | The specified gift slug is invalid |

## Related

[`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.getStarsGiftOptions`](../../method/payments.getStarsGiftOptions/README.md) , [`payments.getUniqueStarGift`](../../method/payments.getUniqueStarGift/README.md) , [`payments.getStarGiftActiveAuctions`](../../method/payments.getStarGiftActiveAuctions/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Added
