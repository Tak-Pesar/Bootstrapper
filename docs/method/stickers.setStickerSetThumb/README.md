[Overview](../../README.md) / [Methods](../../methods.md) / [stickers](../../methods.md#stickers) / setStickerSetThumb

# stickers.setStickerSetThumb

Set stickerset thumbnail

```tl
stickers.setStickerSetThumb#a76a5392 flags:# stickerset:InputStickerSet thumb:flags.0?InputDocument thumb_document_id:flags.1?long = messages.StickerSet;
```

* ID : `#a76a5392`
* Schema : API , Layer 233
* Added : [Layer 112](../../layer/112/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stickers.setStickerSetThumb/](https://tl.liveproto.dev/method/stickers.setStickerSetThumb/)
* Telegram docs : [core.telegram.org/method/stickers.setStickerSetThumb](https://core.telegram.org/method/stickers.setStickerSetThumb)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | Stickerset |
| `thumb` | [`InputDocument`](../../type/InputDocument/README.md) | Optional `flags.0` | Thumbnail (only for normal stickersets, not custom emoji stickersets) |
| `thumb_document_id` | `long` | Optional `flags.1` | Only for custom emoji stickersets, ID of a custom emoji present in the set to use as thumbnail; pass 0 to fallback to the first custom emoji of the set |

## Result

[`messages.StickerSet`](../../type/messages.StickerSet/README.md)

Constructors that can be returned : [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STICKERSET_INVALID` | The provided sticker set is invalid |
| 400 | `STICKER_THUMB_PNG_NOPNG` | Incorrect stickerset thumb file provided, PNG / WEBP expected |
| 400 | `STICKER_THUMB_TGS_NOTGS` | Incorrect stickerset TGS thumb file provided |

## Related

[`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.deleteStickerSet`](../../method/stickers.deleteStickerSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md) , [`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.replaceSticker`](../../method/stickers.replaceSticker/README.md) , [`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Changed
* [Layer 112](../../layer/112/README.md) : Added
