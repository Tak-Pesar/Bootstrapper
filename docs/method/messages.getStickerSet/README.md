[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getStickerSet

# messages.getStickerSet

Get info about a stickerset

```tl
messages.getStickerSet#c8a0ec74 stickerset:InputStickerSet hash:int = messages.StickerSet;
```

* ID : `#c8a0ec74`
* Schema : API , Layer 233
* Added : [Layer 29](../../layer/29/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getStickerSet/](https://tl.liveproto.dev/method/messages.getStickerSet/)
* Telegram docs : [core.telegram.org/method/messages.getStickerSet](https://core.telegram.org/method/messages.getStickerSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | Stickerset |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Result

[`messages.StickerSet`](../../type/messages.StickerSet/README.md)

Constructors that can be returned : [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `EMOTICON_STICKERPACK_MISSING` | [inputStickerSetDice](../../constructor/inputStickerSetDice/README.md).emoji cannot be empty |
| 406 | `STICKERSET_INVALID` | The provided sticker set is invalid |

## Related

[`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFavedStickers`](../../method/messages.getFavedStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getMaskStickers`](../../method/messages.getMaskStickers/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 29](../../layer/29/README.md) : Added
