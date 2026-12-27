[Overview](../../README.md) / [Methods](../../methods.md) / [stickers](../../methods.md#stickers) / changeStickerPosition

# stickers.changeStickerPosition

Changes the absolute position of a sticker in the set to which it belongs. The sticker set must have been created by the current user/bot

```tl
stickers.changeStickerPosition#ffb6d4ca sticker:InputDocument position:int = messages.StickerSet;
```

* ID : `#ffb6d4ca`
* Schema : API , Layer 233
* Added : [Layer 68](../../layer/68/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stickers.changeStickerPosition/](https://tl.liveproto.dev/method/stickers.changeStickerPosition/)
* Telegram docs : [core.telegram.org/method/stickers.changeStickerPosition](https://core.telegram.org/method/stickers.changeStickerPosition)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `sticker` | [`InputDocument`](../../type/InputDocument/README.md) | Required | The sticker |
| `position` | `int` | Required | The new position of the sticker, zero-based |

## Result

[`messages.StickerSet`](../../type/messages.StickerSet/README.md)

Constructors that can be returned : [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STICKER_INVALID` | The provided sticker is invalid |

## Related

[`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.replaceSticker`](../../method/stickers.replaceSticker/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.deleteStickerSet`](../../method/stickers.deleteStickerSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md)

## Layer history

* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Added
