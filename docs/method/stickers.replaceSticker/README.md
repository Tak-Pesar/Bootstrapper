[Overview](../../README.md) / [Methods](../../methods.md) / [stickers](../../methods.md#stickers) / replaceSticker

# stickers.replaceSticker

Replace a sticker in a stickerset

```tl
stickers.replaceSticker#4696459a sticker:InputDocument new_sticker:InputStickerSetItem = messages.StickerSet;
```

* ID : `#4696459a`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stickers.replaceSticker/](https://tl.liveproto.dev/method/stickers.replaceSticker/)
* Telegram docs : [core.telegram.org/method/stickers.replaceSticker](https://core.telegram.org/method/stickers.replaceSticker)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `sticker` | [`InputDocument`](../../type/InputDocument/README.md) | Required | Old sticker document |
| `new_sticker` | [`InputStickerSetItem`](../../type/InputStickerSetItem/README.md) | Required | New sticker |

## Result

[`messages.StickerSet`](../../type/messages.StickerSet/README.md)

Constructors that can be returned : [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STICKER_INVALID` | The provided sticker is invalid |

## Related

[`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.deleteStickerSet`](../../method/stickers.deleteStickerSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
