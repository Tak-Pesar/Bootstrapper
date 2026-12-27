[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reorderStickerSets

# messages.reorderStickerSets

Reorder installed stickersets

```tl
messages.reorderStickerSets#78337739 flags:# masks:flags.0?true emojis:flags.1?true order:Vector<long> = Bool;
```

* ID : `#78337739`
* Schema : API , Layer 233
* Added : [Layer 43](../../layer/43/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reorderStickerSets/](https://tl.liveproto.dev/method/messages.reorderStickerSets/)
* Telegram docs : [core.telegram.org/method/messages.reorderStickerSets](https://core.telegram.org/method/messages.reorderStickerSets)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `masks` | `true` | Flag `flags.0` | Reorder mask stickersets |
| `emojis` | `true` | Flag `flags.1` | Reorder custom emoji stickersets |
| `order` | `Vector<long>` | Required | New stickerset order by stickerset IDs |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.getStickerSet`](../../method/messages.getStickerSet/README.md) , [`messages.installStickerSet`](../../method/messages.installStickerSet/README.md) , [`messages.searchStickerSets`](../../method/messages.searchStickerSets/README.md) , [`messages.toggleStickerSets`](../../method/messages.toggleStickerSets/README.md) , [`messages.uninstallStickerSet`](../../method/messages.uninstallStickerSet/README.md) , [`messages.searchEmojiStickerSets`](../../method/messages.searchEmojiStickerSets/README.md) , [`messages.faveSticker`](../../method/messages.faveSticker/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 43](../../layer/43/README.md) : Added
