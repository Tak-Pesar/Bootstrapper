[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftAttributeBackdrop

# starGiftAttributeBackdrop

The backdrop of a collectible gift

```tl
starGiftAttributeBackdrop#9f2504e4 name:string backdrop_id:int center_color:int edge_color:int pattern_color:int text_color:int rarity:StarGiftAttributeRarity = StarGiftAttribute;
```

* ID : `#9f2504e4`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftAttributeBackdrop/](https://tl.liveproto.dev/constructor/starGiftAttributeBackdrop/)
* Telegram docs : [core.telegram.org/constructor/starGiftAttributeBackdrop](https://core.telegram.org/constructor/starGiftAttributeBackdrop)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `name` | `string` | Required | Name of the backdrop |
| `backdrop_id` | `int` | Required | Unique ID of the backdrop |
| `center_color` | `int` | Required | Color of the center of the backdrop in RGB24 format |
| `edge_color` | `int` | Required | Color of the edges of the backdrop in RGB24 format |
| `pattern_color` | `int` | Required | Color of the [starGiftAttributePattern](../../constructor/starGiftAttributePattern/README.md) applied on the backdrop in RGB24 format |
| `text_color` | `int` | Required | Color of the text on the backdrop in RGB24 format |
| `rarity` | [`StarGiftAttributeRarity`](../../type/StarGiftAttributeRarity/README.md) | Required | Rarity of this backdrop |

## Type

[`StarGiftAttribute`](../../type/StarGiftAttribute/README.md)

Other constructors of this type : [`starGiftAttributeModel`](../../constructor/starGiftAttributeModel/README.md) , [`starGiftAttributePattern`](../../constructor/starGiftAttributePattern/README.md) , [`starGiftAttributeOriginalDetails`](../../constructor/starGiftAttributeOriginalDetails/README.md)

## Related

[`starGiftAttributeIdBackdrop`](../../constructor/starGiftAttributeIdBackdrop/README.md) , [`starGiftAttributeCounter`](../../constructor/starGiftAttributeCounter/README.md) , [`starGiftAttributeModel`](../../constructor/starGiftAttributeModel/README.md) , [`starGiftAttributePattern`](../../constructor/starGiftAttributePattern/README.md) , [`starGiftAttributeRarity`](../../constructor/starGiftAttributeRarity/README.md) , [`starGiftAttributeIdModel`](../../constructor/starGiftAttributeIdModel/README.md) , [`starGiftAttributeIdPattern`](../../constructor/starGiftAttributeIdPattern/README.md) , [`starGiftAttributeOriginalDetails`](../../constructor/starGiftAttributeOriginalDetails/README.md)

## Layer history

* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 203](../../layer/203/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
