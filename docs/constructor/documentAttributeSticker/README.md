[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / documentAttributeSticker

# documentAttributeSticker

Defines a sticker

```tl
documentAttributeSticker#6319d612 flags:# mask:flags.1?true alt:string stickerset:InputStickerSet mask_coords:flags.0?MaskCoords = DocumentAttribute;
```

* ID : `#6319d612`
* Schema : API , Layer 233
* Added : [Layer 22](../../layer/22/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/documentAttributeSticker/](https://tl.liveproto.dev/constructor/documentAttributeSticker/)
* Telegram docs : [core.telegram.org/constructor/documentAttributeSticker](https://core.telegram.org/constructor/documentAttributeSticker)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `mask` | `true` | Flag `flags.1` | Whether this is a mask sticker |
| `alt` | `string` | Required | Alternative emoji representation of sticker |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | Associated stickerset |
| `mask_coords` | [`MaskCoords`](../../type/MaskCoords/README.md) | Optional `flags.0` | Mask coordinates (if this is a mask sticker, attached to a photo) |

## Type

[`DocumentAttribute`](../../type/DocumentAttribute/README.md)

Other constructors of this type : [`documentAttributeImageSize`](../../constructor/documentAttributeImageSize/README.md) , [`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md) , [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) , [`documentAttributeHasStickers`](../../constructor/documentAttributeHasStickers/README.md) , [`documentAttributeCustomEmoji`](../../constructor/documentAttributeCustomEmoji/README.md)

## Related

[`documentAttributeHasStickers`](../../constructor/documentAttributeHasStickers/README.md) , [`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) , [`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md) , [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`documentAttributeCustomEmoji`](../../constructor/documentAttributeCustomEmoji/README.md) , [`documentAttributeImageSize`](../../constructor/documentAttributeImageSize/README.md) , [`webPageAttributeStickerSet`](../../constructor/webPageAttributeStickerSet/README.md)

## Layer history

* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 29](../../layer/29/README.md) : Changed
* [Layer 25](../../layer/25/README.md) : Changed
* [Layer 22](../../layer/22/README.md) : Added
