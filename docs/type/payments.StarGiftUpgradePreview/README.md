[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / StarGiftUpgradePreview

# payments.StarGiftUpgradePreview

A preview of the possible attributes (chosen randomly) a gift can receive after upgrading it to a collectible gift , see here for more info

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.StarGiftUpgradePreview/](https://tl.liveproto.dev/type/payments.StarGiftUpgradePreview/)
* Telegram docs : [core.telegram.org/type/payments.StarGiftUpgradePreview](https://core.telegram.org/type/payments.StarGiftUpgradePreview)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.starGiftUpgradePreview`](../../constructor/payments.starGiftUpgradePreview/README.md) | `#3de1dfed` | A preview of the possible attributes (chosen randomly) a gift can receive after upgrading it to a collectible gift , see here for more info |

## Signature

```tl
payments.starGiftUpgradePreview#3de1dfed sample_attributes:Vector<StarGiftAttribute> prices:Vector<StarGiftUpgradePrice> next_prices:Vector<StarGiftUpgradePrice> = payments.StarGiftUpgradePreview;
```

## Used by

### Returned by 1

[`payments.getStarGiftUpgradePreview`](../../method/payments.getStarGiftUpgradePreview/README.md)

## Layer history

* [Layer 196](../../layer/196/README.md) : Added
