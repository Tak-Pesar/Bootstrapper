[Overview](../../README.md) / [Methods](../../methods.md) / [stickers](../../methods.md#stickers) / renameStickerSet

# stickers.renameStickerSet

Renames a stickerset

```tl
stickers.renameStickerSet#124b1c00 stickerset:InputStickerSet title:string = messages.StickerSet;
```

* ID : `#124b1c00`
* Schema : API , Layer 233
* Added : [Layer 153](../../layer/153/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stickers.renameStickerSet/](https://tl.liveproto.dev/method/stickers.renameStickerSet/)
* Telegram docs : [core.telegram.org/method/stickers.renameStickerSet](https://core.telegram.org/method/stickers.renameStickerSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | Stickerset to rename |
| `title` | `string` | Required | New stickerset title |

## Result

[`messages.StickerSet`](../../type/messages.StickerSet/README.md)

Constructors that can be returned : [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STICKERSET_INVALID` | The provided sticker set is invalid |

## Related

[`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.deleteStickerSet`](../../method/stickers.deleteStickerSet/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md) , [`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.replaceSticker`](../../method/stickers.replaceSticker/README.md) , [`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md)

## Layer history

* [Layer 153](../../layer/153/README.md) : Added
