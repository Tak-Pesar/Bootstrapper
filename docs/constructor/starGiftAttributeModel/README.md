[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftAttributeModel

# starGiftAttributeModel

The model of a collectible gift

```tl
starGiftAttributeModel#565251e2 flags:# crafted:flags.0?true name:string document:Document rarity:StarGiftAttributeRarity = StarGiftAttribute;
```

* ID : `#565251e2`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftAttributeModel/](https://tl.liveproto.dev/constructor/starGiftAttributeModel/)
* Telegram docs : [core.telegram.org/constructor/starGiftAttributeModel](https://core.telegram.org/constructor/starGiftAttributeModel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `crafted` | `true` | Flag `flags.0` | This model is reserved for crafting , and should be filtered out from regular upgrade previews |
| `name` | `string` | Required | Name of the model |
| `document` | [`Document`](../../type/Document/README.md) | Required | The sticker representing the upgraded gift |
| `rarity` | [`StarGiftAttributeRarity`](../../type/StarGiftAttributeRarity/README.md) | Required | Rarity of this model |

## Type

[`StarGiftAttribute`](../../type/StarGiftAttribute/README.md)

Other constructors of this type : [`starGiftAttributePattern`](../../constructor/starGiftAttributePattern/README.md) , [`starGiftAttributeBackdrop`](../../constructor/starGiftAttributeBackdrop/README.md) , [`starGiftAttributeOriginalDetails`](../../constructor/starGiftAttributeOriginalDetails/README.md)

## Related

[`starGiftAttributeIdModel`](../../constructor/starGiftAttributeIdModel/README.md) , [`starGiftAttributeBackdrop`](../../constructor/starGiftAttributeBackdrop/README.md) , [`starGiftAttributeCounter`](../../constructor/starGiftAttributeCounter/README.md) , [`starGiftAttributePattern`](../../constructor/starGiftAttributePattern/README.md) , [`starGiftAttributeRarity`](../../constructor/starGiftAttributeRarity/README.md) , [`starGiftAttributeIdBackdrop`](../../constructor/starGiftAttributeIdBackdrop/README.md) , [`starGiftAttributeIdPattern`](../../constructor/starGiftAttributeIdPattern/README.md) , [`starGiftAttributeOriginalDetails`](../../constructor/starGiftAttributeOriginalDetails/README.md)

## Layer history

* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
