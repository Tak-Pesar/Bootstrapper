[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / searchEmojiStickerSets

# messages.searchEmojiStickerSets

Search for custom emoji stickersets

```tl
messages.searchEmojiStickerSets#92b4494c flags:# exclude_featured:flags.0?true q:string hash:long = messages.FoundStickerSets;
```

* ID : `#92b4494c`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.searchEmojiStickerSets/](https://tl.liveproto.dev/method/messages.searchEmojiStickerSets/)
* Telegram docs : [core.telegram.org/method/messages.searchEmojiStickerSets](https://core.telegram.org/method/messages.searchEmojiStickerSets)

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

[`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.searchStickerSets`](../../method/messages.searchStickerSets/README.md) , [`messages.getEmojiStickerGroups`](../../method/messages.getEmojiStickerGroups/README.md) , [`messages.getFeaturedEmojiStickers`](../../method/messages.getFeaturedEmojiStickers/README.md) , [`messages.searchStickers`](../../method/messages.searchStickers/README.md) , [`messages.getStickerSet`](../../method/messages.getStickerSet/README.md) , [`messages.installStickerSet`](../../method/messages.installStickerSet/README.md) , [`messages.reorderStickerSets`](../../method/messages.reorderStickerSets/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
