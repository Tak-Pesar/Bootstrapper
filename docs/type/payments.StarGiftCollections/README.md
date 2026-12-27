[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / StarGiftCollections

# payments.StarGiftCollections

Represents a list of star gift collections

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.StarGiftCollections/](https://tl.liveproto.dev/type/payments.StarGiftCollections/)
* Telegram docs : [core.telegram.org/type/payments.StarGiftCollections](https://core.telegram.org/type/payments.StarGiftCollections)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.starGiftCollectionsNotModified`](../../constructor/payments.starGiftCollectionsNotModified/README.md) | `#a0ba4f17` | The list of star gift collections hasn't changed |
| [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) | `#8a2932f3` | Represents a list of star gift collections |

## Signature

```tl
payments.starGiftCollectionsNotModified#a0ba4f17 = payments.StarGiftCollections;
payments.starGiftCollections#8a2932f3 collections:Vector<StarGiftCollection> = payments.StarGiftCollections;
```

## Used by

### Returned by 1

[`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md)

## Layer history

* [Layer 210](../../layer/210/README.md) : Added
