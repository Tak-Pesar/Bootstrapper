[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarGiftUpgradeAttributes

# payments.getStarGiftUpgradeAttributes

Obtains the full list of just the collectible attributes that may appear for a gift type once it's upgraded to a collectible gift

```tl
payments.getStarGiftUpgradeAttributes#6d038b58 gift_id:long = payments.StarGiftUpgradeAttributes;
```

* ID : `#6d038b58`
* Schema : API , Layer 233
* Added : [Layer 220](../../layer/220/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarGiftUpgradeAttributes/](https://tl.liveproto.dev/method/payments.getStarGiftUpgradeAttributes/)
* Telegram docs : [core.telegram.org/method/payments.getStarGiftUpgradeAttributes](https://core.telegram.org/method/payments.getStarGiftUpgradeAttributes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `gift_id` | `long` | Required | Non-collectible base gift ID, from [starGift](../../constructor/starGift/README.md).id |

## Result

[`payments.StarGiftUpgradeAttributes`](../../type/payments.StarGiftUpgradeAttributes/README.md)

Constructors that can be returned : [`payments.starGiftUpgradeAttributes`](../../constructor/payments.starGiftUpgradeAttributes/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STARGIFT_INVALID` | The passed gift is invalid |

## Related

[`payments.getStarGiftUpgradePreview`](../../method/payments.getStarGiftUpgradePreview/README.md) , [`payments.upgradeStarGift`](../../method/payments.upgradeStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Added
