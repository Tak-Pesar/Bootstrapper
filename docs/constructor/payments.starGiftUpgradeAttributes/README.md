[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / starGiftUpgradeAttributes

# payments.starGiftUpgradeAttributes

List of just the collectible attributes that may appear for a gift type once it's upgraded to a collectible gift

```tl
payments.starGiftUpgradeAttributes#46c6e36f attributes:Vector<StarGiftAttribute> = payments.StarGiftUpgradeAttributes;
```

* ID : `#46c6e36f`
* Schema : API , Layer 233
* Added : [Layer 220](../../layer/220/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.starGiftUpgradeAttributes/](https://tl.liveproto.dev/constructor/payments.starGiftUpgradeAttributes/)
* Telegram docs : [core.telegram.org/constructor/payments.starGiftUpgradeAttributes](https://core.telegram.org/constructor/payments.starGiftUpgradeAttributes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `attributes` | `Vector<`[`StarGiftAttribute`](../../type/StarGiftAttribute/README.md)`>` | Required | Full list of possible attributes that may be assigned when gifts of the specified type are turned into collectible gifts , including craft-only models marked with [starGiftAttributeModel](../../constructor/starGiftAttributeModel/README.md).crafted |

## Type

[`payments.StarGiftUpgradeAttributes`](../../type/payments.StarGiftUpgradeAttributes/README.md)

## Related

[`payments.starGiftUpgradePreview`](../../constructor/payments.starGiftUpgradePreview/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Added
