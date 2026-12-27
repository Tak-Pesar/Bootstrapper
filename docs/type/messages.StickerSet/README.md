[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / StickerSet

# messages.StickerSet

Stickerset

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.StickerSet/](https://tl.liveproto.dev/type/messages.StickerSet/)
* Telegram docs : [core.telegram.org/type/messages.StickerSet](https://core.telegram.org/type/messages.StickerSet)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) | `#6e153f16` | Stickerset and stickers inside it |
| [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md) | `#d3f924eb` | The stickerset hasn't changed |

## Signature

```tl
messages.stickerSet#6e153f16 set:StickerSet packs:Vector<StickerPack> keywords:Vector<StickerKeyword> documents:Vector<Document> = messages.StickerSet;
messages.stickerSetNotModified#d3f924eb = messages.StickerSet;
```

## Used by

### Returned by 9

[`messages.getStickerSet`](../../method/messages.getStickerSet/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md) , [`stickers.replaceSticker`](../../method/stickers.replaceSticker/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md)

### Contained in 1

[`updateNewStickerSet`](../../constructor/updateNewStickerSet/README.md)

## Layer history

* [Layer 29](../../layer/29/README.md) : Added
