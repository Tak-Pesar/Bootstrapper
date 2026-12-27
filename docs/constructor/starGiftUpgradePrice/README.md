[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftUpgradePrice

# starGiftUpgradePrice

Indicates the price for a gift upgrade starting from a specific point in time

```tl
starGiftUpgradePrice#99ea331d date:int upgrade_stars:long = StarGiftUpgradePrice;
```

* ID : `#99ea331d`
* Schema : API , Layer 233
* Added : [Layer 215](../../layer/215/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftUpgradePrice/](https://tl.liveproto.dev/constructor/starGiftUpgradePrice/)
* Telegram docs : [core.telegram.org/constructor/starGiftUpgradePrice](https://core.telegram.org/constructor/starGiftUpgradePrice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `date` | `int` | Required | UNIX timestamp indicating when the price will be in effect |
| `upgrade_stars` | `long` | Required | Upgrade price |

## Type

[`StarGiftUpgradePrice`](../../type/StarGiftUpgradePrice/README.md)

## Related

[`inputInvoiceStarGiftUpgrade`](../../constructor/inputInvoiceStarGiftUpgrade/README.md) , [`inputInvoiceStarGiftPrepaidUpgrade`](../../constructor/inputInvoiceStarGiftPrepaidUpgrade/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`savedStarGift`](../../constructor/savedStarGift/README.md) , [`starGiftBackground`](../../constructor/starGiftBackground/README.md) , [`starGiftCollection`](../../constructor/starGiftCollection/README.md) , [`starGiftUnique`](../../constructor/starGiftUnique/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md)

## Layer history

* [Layer 215](../../layer/215/README.md) : Added
