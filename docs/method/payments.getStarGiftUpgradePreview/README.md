[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarGiftUpgradePreview

# payments.getStarGiftUpgradePreview

Obtain a preview of the possible attributes (chosen randomly) a gift can receive after upgrading it to a collectible gift , see here for more info

```tl
payments.getStarGiftUpgradePreview#9c9abcb1 gift_id:long = payments.StarGiftUpgradePreview;
```

* ID : `#9c9abcb1`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarGiftUpgradePreview/](https://tl.liveproto.dev/method/payments.getStarGiftUpgradePreview/)
* Telegram docs : [core.telegram.org/method/payments.getStarGiftUpgradePreview](https://core.telegram.org/method/payments.getStarGiftUpgradePreview)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `gift_id` | `long` | Required | The gift to upgrade |

## Result

[`payments.StarGiftUpgradePreview`](../../type/payments.StarGiftUpgradePreview/README.md)

Constructors that can be returned : [`payments.starGiftUpgradePreview`](../../constructor/payments.starGiftUpgradePreview/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STARGIFT_INVALID` | The passed gift is invalid |
| 400 | `STARGIFT_UPGRADE_UNAVAILABLE` | A received gift can only be upgraded to a collectible gift if the [messageActionStarGift](../../constructor/messageActionStarGift/README.md)/[savedStarGift](../../constructor/savedStarGift/README.md).can\_upgrade flag is set |

## Related

[`payments.getStarGiftUpgradeAttributes`](../../method/payments.getStarGiftUpgradeAttributes/README.md) , [`payments.upgradeStarGift`](../../method/payments.upgradeStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md)

## Layer history

* [Layer 196](../../layer/196/README.md) : Added
