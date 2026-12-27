[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MaskCoords

# MaskCoords

Mask coordinates (if this is a mask sticker, attached to a photo)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MaskCoords/](https://tl.liveproto.dev/type/MaskCoords/)
* Telegram docs : [core.telegram.org/type/MaskCoords](https://core.telegram.org/type/MaskCoords)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`maskCoords`](../../constructor/maskCoords/README.md) | `#aed6dbb2` | Position on a photo where a mask should be placed when attaching stickers to media |

## Signature

```tl
maskCoords#aed6dbb2 n:int x:double y:double zoom:double = MaskCoords;
```

## Used by

### Accepted by 1

[`stickers.changeSticker`](../../method/stickers.changeSticker/README.md)

### Contained in 2

[`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`inputStickerSetItem`](../../constructor/inputStickerSetItem/README.md)

## Layer history

* [Layer 56](../../layer/56/README.md) : Added
