[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarGiftAttribute

# StarGiftAttribute

An attribute of a collectible gift

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarGiftAttribute/](https://tl.liveproto.dev/type/StarGiftAttribute/)
* Telegram docs : [core.telegram.org/type/StarGiftAttribute](https://core.telegram.org/type/StarGiftAttribute)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starGiftAttributeModel`](../../constructor/starGiftAttributeModel/README.md) | `#565251e2` | The model of a collectible gift |
| [`starGiftAttributePattern`](../../constructor/starGiftAttributePattern/README.md) | `#4e7085ea` | A sticker applied on the backdrop of a collectible gift using a repeating pattern |
| [`starGiftAttributeBackdrop`](../../constructor/starGiftAttributeBackdrop/README.md) | `#9f2504e4` | The backdrop of a collectible gift |
| [`starGiftAttributeOriginalDetails`](../../constructor/starGiftAttributeOriginalDetails/README.md) | `#e0bff26c` | Info about the sender, receiver and message attached to the original gift , before it was upgraded to a collectible gift |

## Signature

```tl
starGiftAttributeModel#565251e2 flags:# crafted:flags.0?true name:string document:Document rarity:StarGiftAttributeRarity = StarGiftAttribute;
starGiftAttributePattern#4e7085ea name:string document:Document rarity:StarGiftAttributeRarity = StarGiftAttribute;
starGiftAttributeBackdrop#9f2504e4 name:string backdrop_id:int center_color:int edge_color:int pattern_color:int text_color:int rarity:StarGiftAttributeRarity = StarGiftAttribute;
starGiftAttributeOriginalDetails#e0bff26c flags:# sender_id:flags.0?Peer recipient_id:Peer date:int message:flags.1?TextWithEntities = StarGiftAttribute;
```

## Used by

### Contained in 4

[`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.starGiftUpgradeAttributes`](../../constructor/payments.starGiftUpgradeAttributes/README.md) , [`payments.starGiftUpgradePreview`](../../constructor/payments.starGiftUpgradePreview/README.md) , [`starGiftUnique`](../../constructor/starGiftUnique/README.md)

## Layer history

* [Layer 196](../../layer/196/README.md) : Added
