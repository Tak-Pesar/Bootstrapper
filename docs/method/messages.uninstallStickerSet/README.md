[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / uninstallStickerSet

# messages.uninstallStickerSet

Uninstall a stickerset

```tl
messages.uninstallStickerSet#f96e55de stickerset:InputStickerSet = Bool;
```

* ID : `#f96e55de`
* Schema : API , Layer 233
* Added : [Layer 29](../../layer/29/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.uninstallStickerSet/](https://tl.liveproto.dev/method/messages.uninstallStickerSet/)
* Telegram docs : [core.telegram.org/method/messages.uninstallStickerSet](https://core.telegram.org/method/messages.uninstallStickerSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | The stickerset to uninstall |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `STICKERSET_INVALID` | The provided sticker set is invalid |

## Related

[`messages.getStickerSet`](../../method/messages.getStickerSet/README.md) , [`messages.installStickerSet`](../../method/messages.installStickerSet/README.md) , [`messages.reorderStickerSets`](../../method/messages.reorderStickerSets/README.md) , [`messages.searchStickerSets`](../../method/messages.searchStickerSets/README.md) , [`messages.toggleStickerSets`](../../method/messages.toggleStickerSets/README.md) , [`messages.searchEmojiStickerSets`](../../method/messages.searchEmojiStickerSets/README.md) , [`messages.faveSticker`](../../method/messages.faveSticker/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md)

## Layer history

* [Layer 29](../../layer/29/README.md) : Added
