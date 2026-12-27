[Overview](../../README.md) / [Methods](../../methods.md) / [stickers](../../methods.md#stickers) / removeStickerFromSet

# stickers.removeStickerFromSet

Remove a sticker from the set where it belongs. The sticker set must have been created by the current user/bot

```tl
stickers.removeStickerFromSet#f7760f51 sticker:InputDocument = messages.StickerSet;
```

* ID : `#f7760f51`
* Schema : API , Layer 233
* Added : [Layer 68](../../layer/68/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stickers.removeStickerFromSet/](https://tl.liveproto.dev/method/stickers.removeStickerFromSet/)
* Telegram docs : [core.telegram.org/method/stickers.removeStickerFromSet](https://core.telegram.org/method/stickers.removeStickerFromSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `sticker` | [`InputDocument`](../../type/InputDocument/README.md) | Required | The sticker to remove |

## Result

[`messages.StickerSet`](../../type/messages.StickerSet/README.md)

Constructors that can be returned : [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STICKER_INVALID` | The provided sticker is invalid |

## Related

[`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.deleteStickerSet`](../../method/stickers.deleteStickerSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md) , [`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.replaceSticker`](../../method/stickers.replaceSticker/README.md) , [`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md)

## Layer history

* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Added
