[Overview](../../README.md) / [Methods](../../methods.md) / [stickers](../../methods.md#stickers) / changeSticker

# stickers.changeSticker

Update the keywords, emojis or mask coordinates of a sticker

```tl
stickers.changeSticker#f5537ebc flags:# sticker:InputDocument emoji:flags.0?string mask_coords:flags.1?MaskCoords keywords:flags.2?string = messages.StickerSet;
```

* ID : `#f5537ebc`
* Schema : API , Layer 233
* Added : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stickers.changeSticker/](https://tl.liveproto.dev/method/stickers.changeSticker/)
* Telegram docs : [core.telegram.org/method/stickers.changeSticker](https://core.telegram.org/method/stickers.changeSticker)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `sticker` | [`InputDocument`](../../type/InputDocument/README.md) | Required | The sticker |
| `emoji` | `string` | Optional `flags.0` | If set, updates the emoji list associated to the sticker |
| `mask_coords` | [`MaskCoords`](../../type/MaskCoords/README.md) | Optional `flags.1` | If set, updates the mask coordinates |
| `keywords` | `string` | Optional `flags.2` | If set, updates the sticker keywords (separated by commas). Can't be provided for mask stickers |

## Result

[`messages.StickerSet`](../../type/messages.StickerSet/README.md)

Constructors that can be returned : [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STICKER_INVALID` | The provided sticker is invalid |

## Related

[`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md) , [`stickers.replaceSticker`](../../method/stickers.replaceSticker/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.deleteStickerSet`](../../method/stickers.deleteStickerSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Added
