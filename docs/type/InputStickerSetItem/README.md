[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputStickerSetItem

# InputStickerSetItem

Sticker

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputStickerSetItem/](https://tl.liveproto.dev/type/InputStickerSetItem/)
* Telegram docs : [core.telegram.org/type/InputStickerSetItem](https://core.telegram.org/type/InputStickerSetItem)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputStickerSetItem`](../../constructor/inputStickerSetItem/README.md) | `#32da9e9c` | Sticker in a stickerset |

## Signature

```tl
inputStickerSetItem#32da9e9c flags:# document:InputDocument emoji:string mask_coords:flags.0?MaskCoords keywords:flags.1?string = InputStickerSetItem;
```

## Used by

### Accepted by 3

[`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.replaceSticker`](../../method/stickers.replaceSticker/README.md)

## Layer history

* [Layer 67](../../layer/67/README.md) : Added
* [Layer 64](../../layer/64/README.md) : Added
