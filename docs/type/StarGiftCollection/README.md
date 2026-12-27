[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarGiftCollection

# StarGiftCollection

Represents a star gift collection

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarGiftCollection/](https://tl.liveproto.dev/type/StarGiftCollection/)
* Telegram docs : [core.telegram.org/type/StarGiftCollection](https://core.telegram.org/type/StarGiftCollection)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starGiftCollection`](../../constructor/starGiftCollection/README.md) | `#9d6b13b0` | Represents a star gift collection |

## Signature

```tl
starGiftCollection#9d6b13b0 flags:# collection_id:int title:string icon:flags.0?Document gifts_count:int hash:long = StarGiftCollection;
```

## Used by

### Returned by 2

[`payments.createStarGiftCollection`](../../method/payments.createStarGiftCollection/README.md) , [`payments.updateStarGiftCollection`](../../method/payments.updateStarGiftCollection/README.md)

### Contained in 1

[`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md)

## Layer history

* [Layer 210](../../layer/210/README.md) : Added
