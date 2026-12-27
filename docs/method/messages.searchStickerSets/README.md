[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / searchStickerSets

# messages.searchStickerSets

Search for stickersets

```tl
messages.searchStickerSets#35705b8a flags:# exclude_featured:flags.0?true q:string hash:long = messages.FoundStickerSets;
```

* ID : `#35705b8a`
* Schema : API , Layer 233
* Added : [Layer 76](../../layer/76/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.searchStickerSets/](https://tl.liveproto.dev/method/messages.searchStickerSets/)
* Telegram docs : [core.telegram.org/method/messages.searchStickerSets](https://core.telegram.org/method/messages.searchStickerSets)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `exclude_featured` | `true` | Flag `flags.0` | Exclude featured stickersets from results |
| `q` | `string` | Required | Query string |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.FoundStickerSets`](../../type/messages.FoundStickerSets/README.md)

Constructors that can be returned : [`messages.foundStickerSetsNotModified`](../../constructor/messages.foundStickerSetsNotModified/README.md) , [`messages.foundStickerSets`](../../constructor/messages.foundStickerSets/README.md)

## Related

[`messages.searchEmojiStickerSets`](../../method/messages.searchEmojiStickerSets/README.md) , [`messages.searchStickers`](../../method/messages.searchStickers/README.md) , [`messages.getStickerSet`](../../method/messages.getStickerSet/README.md) , [`messages.installStickerSet`](../../method/messages.installStickerSet/README.md) , [`messages.reorderStickerSets`](../../method/messages.reorderStickerSets/README.md) , [`messages.toggleStickerSets`](../../method/messages.toggleStickerSets/README.md) , [`messages.uninstallStickerSet`](../../method/messages.uninstallStickerSet/README.md) , [`messages.faveSticker`](../../method/messages.faveSticker/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Added
