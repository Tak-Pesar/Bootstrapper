[Overview](../../README.md) / [Methods](../../methods.md) / [stickers](../../methods.md#stickers) / addStickerToSet

# stickers.addStickerToSet

Add a sticker to a stickerset. The sticker set must have been created by the current user/bot

```tl
stickers.addStickerToSet#8653febe stickerset:InputStickerSet sticker:InputStickerSetItem = messages.StickerSet;
```

* ID : `#8653febe`
* Schema : API , Layer 233
* Added : [Layer 68](../../layer/68/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stickers.addStickerToSet/](https://tl.liveproto.dev/method/stickers.addStickerToSet/)
* Telegram docs : [core.telegram.org/method/stickers.addStickerToSet](https://core.telegram.org/method/stickers.addStickerToSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | The stickerset |
| `sticker` | [`InputStickerSetItem`](../../type/InputStickerSetItem/README.md) | Required | The sticker |

## Result

[`messages.StickerSet`](../../type/messages.StickerSet/README.md)

Constructors that can be returned : [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STICKERPACK_STICKERS_TOO_MUCH` | There are too many stickers in this stickerpack, you can't add any more |
| 406 | `STICKERSET_INVALID` | The provided sticker set is invalid |
| 400 | `STICKERS_TOO_MUCH` | There are too many stickers in this stickerpack, you can't add any more |
| 400 | `STICKER_PNG_NOPNG` | One of the specified stickers is not a valid PNG file |
| 400 | `STICKER_TGS_NOTGS` | Invalid TGS sticker provided |

## Related

[`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.deleteStickerSet`](../../method/stickers.deleteStickerSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md) , [`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.replaceSticker`](../../method/stickers.replaceSticker/README.md) , [`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md)

## Layer history

* [Layer 68](../../layer/68/README.md) : Added
* [Layer 64](../../layer/64/README.md) : Added
