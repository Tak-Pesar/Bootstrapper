[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / toggleStickerSets

# messages.toggleStickerSets

Apply changes to multiple stickersets

```tl
messages.toggleStickerSets#b5052fea flags:# uninstall:flags.0?true archive:flags.1?true unarchive:flags.2?true stickersets:Vector<InputStickerSet> = Bool;
```

* ID : `#b5052fea`
* Schema : API , Layer 233
* Added : [Layer 110](../../layer/110/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.toggleStickerSets/](https://tl.liveproto.dev/method/messages.toggleStickerSets/)
* Telegram docs : [core.telegram.org/method/messages.toggleStickerSets](https://core.telegram.org/method/messages.toggleStickerSets)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `uninstall` | `true` | Flag `flags.0` | Uninstall the specified stickersets |
| `archive` | `true` | Flag `flags.1` | Archive the specified stickersets |
| `unarchive` | `true` | Flag `flags.2` | Unarchive the specified stickersets |
| `stickersets` | `Vector<`[`InputStickerSet`](../../type/InputStickerSet/README.md)`>` | Required | Stickersets to act upon |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.getStickerSet`](../../method/messages.getStickerSet/README.md) , [`messages.installStickerSet`](../../method/messages.installStickerSet/README.md) , [`messages.reorderStickerSets`](../../method/messages.reorderStickerSets/README.md) , [`messages.searchStickerSets`](../../method/messages.searchStickerSets/README.md) , [`messages.uninstallStickerSet`](../../method/messages.uninstallStickerSet/README.md) , [`messages.searchEmojiStickerSets`](../../method/messages.searchEmojiStickerSets/README.md) , [`messages.faveSticker`](../../method/messages.faveSticker/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md)

## Layer history

* [Layer 110](../../layer/110/README.md) : Added
