[Overview](../../README.md) / [Methods](../../methods.md) / [stickers](../../methods.md#stickers) / deleteStickerSet

# stickers.deleteStickerSet

Deletes a stickerset we created

```tl
stickers.deleteStickerSet#87704394 stickerset:InputStickerSet = Bool;
```

* ID : `#87704394`
* Schema : API , Layer 233
* Added : [Layer 153](../../layer/153/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stickers.deleteStickerSet/](https://tl.liveproto.dev/method/stickers.deleteStickerSet/)
* Telegram docs : [core.telegram.org/method/stickers.deleteStickerSet](https://core.telegram.org/method/stickers.deleteStickerSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | Stickerset to delete |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STICKERSET_INVALID` | The provided sticker set is invalid |

## Related

[`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md) , [`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.replaceSticker`](../../method/stickers.replaceSticker/README.md) , [`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md)

## Layer history

* [Layer 153](../../layer/153/README.md) : Added
