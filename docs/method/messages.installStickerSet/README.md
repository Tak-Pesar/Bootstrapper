[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / installStickerSet

# messages.installStickerSet

Install a stickerset

```tl
messages.installStickerSet#c78fe460 stickerset:InputStickerSet archived:Bool = messages.StickerSetInstallResult;
```

* ID : `#c78fe460`
* Schema : API , Layer 233
* Added : [Layer 29](../../layer/29/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.installStickerSet/](https://tl.liveproto.dev/method/messages.installStickerSet/)
* Telegram docs : [core.telegram.org/method/messages.installStickerSet](https://core.telegram.org/method/messages.installStickerSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | Stickerset to install |
| `archived` | [`Bool`](../../type/Bool/README.md) | Required | Whether to archive stickerset |

## Result

[`messages.StickerSetInstallResult`](../../type/messages.StickerSetInstallResult/README.md)

Constructors that can be returned : [`messages.stickerSetInstallResultSuccess`](../../constructor/messages.stickerSetInstallResultSuccess/README.md) , [`messages.stickerSetInstallResultArchive`](../../constructor/messages.stickerSetInstallResultArchive/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `STICKERSET_INVALID` | The provided sticker set is invalid |

## Related

[`messages.getStickerSet`](../../method/messages.getStickerSet/README.md) , [`messages.reorderStickerSets`](../../method/messages.reorderStickerSets/README.md) , [`messages.searchStickerSets`](../../method/messages.searchStickerSets/README.md) , [`messages.toggleStickerSets`](../../method/messages.toggleStickerSets/README.md) , [`messages.uninstallStickerSet`](../../method/messages.uninstallStickerSet/README.md) , [`messages.searchEmojiStickerSets`](../../method/messages.searchEmojiStickerSets/README.md) , [`messages.faveSticker`](../../method/messages.faveSticker/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md)

## Layer history

* [Layer 54](../../layer/54/README.md) : Changed
* [Layer 32](../../layer/32/README.md) : Changed
* [Layer 29](../../layer/29/README.md) : Added
