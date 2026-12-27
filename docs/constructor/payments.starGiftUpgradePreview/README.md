[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / starGiftUpgradePreview

# payments.starGiftUpgradePreview

A preview of the possible attributes (chosen randomly) a gift can receive after upgrading it to a collectible gift , see here for more info

```tl
payments.starGiftUpgradePreview#3de1dfed sample_attributes:Vector<StarGiftAttribute> prices:Vector<StarGiftUpgradePrice> next_prices:Vector<StarGiftUpgradePrice> = payments.StarGiftUpgradePreview;
```

* ID : `#3de1dfed`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.starGiftUpgradePreview/](https://tl.liveproto.dev/constructor/payments.starGiftUpgradePreview/)
* Telegram docs : [core.telegram.org/constructor/payments.starGiftUpgradePreview](https://core.telegram.org/constructor/payments.starGiftUpgradePreview)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `sample_attributes` | `Vector<`[`StarGiftAttribute`](../../type/StarGiftAttribute/README.md)`>` | Required | Possible gift attributes |
| `prices` | `Vector<`[`StarGiftUpgradePrice`](../../type/StarGiftUpgradePrice/README.md)`>` | Required | Contains a similar list of upgrade prices and timestamps, not as granular as in next\_prices (i.e. prices are approximately 1 month apart), to be used mainly to scale the price graph, and to show a more general future overview of the upgrade price |
| `next_prices` | `Vector<`[`StarGiftUpgradePrice`](../../type/StarGiftUpgradePrice/README.md)`>` | Required | Contains the current upgrade price and a list of future prices, each associated to a UNIX timestamp that indicates when the price comes in effect (the current price is valid only until the next one comes into effect, and so on for all prices in the list) |

## Type

[`payments.StarGiftUpgradePreview`](../../type/payments.StarGiftUpgradePreview/README.md)

## Related

[`payments.starGiftUpgradeAttributes`](../../constructor/payments.starGiftUpgradeAttributes/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md)

## Layer history

* [Layer 215](../../layer/215/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
