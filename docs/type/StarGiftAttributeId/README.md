[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarGiftAttributeId

# StarGiftAttributeId

Represents the identifier of a collectible gift attribute

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarGiftAttributeId/](https://tl.liveproto.dev/type/StarGiftAttributeId/)
* Telegram docs : [core.telegram.org/type/StarGiftAttributeId](https://core.telegram.org/type/StarGiftAttributeId)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starGiftAttributeIdModel`](../../constructor/starGiftAttributeIdModel/README.md) | `#48aaae3c` | The ID of a model of a collectible gift |
| [`starGiftAttributeIdPattern`](../../constructor/starGiftAttributeIdPattern/README.md) | `#4a162433` | The ID of a pattern of a collectible gift |
| [`starGiftAttributeIdBackdrop`](../../constructor/starGiftAttributeIdBackdrop/README.md) | `#1f01c757` | The ID of a backdrop of a collectible gift |

## Signature

```tl
starGiftAttributeIdModel#48aaae3c document_id:long = StarGiftAttributeId;
starGiftAttributeIdPattern#4a162433 document_id:long = StarGiftAttributeId;
starGiftAttributeIdBackdrop#1f01c757 backdrop_id:int = StarGiftAttributeId;
```

## Used by

### Accepted by 1

[`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md)

### Contained in 1

[`starGiftAttributeCounter`](../../constructor/starGiftAttributeCounter/README.md)

## Layer history

* [Layer 203](../../layer/203/README.md) : Added
