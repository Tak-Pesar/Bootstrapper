[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getEmojiStickers

# messages.getEmojiStickers

Gets the list of currently installed custom emoji stickersets

```tl
messages.getEmojiStickers#fbfca18f hash:long = messages.AllStickers;
```

* ID : `#fbfca18f`
* Schema : API , Layer 233
* Added : [Layer 144](../../layer/144/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getEmojiStickers/](https://tl.liveproto.dev/method/messages.getEmojiStickers/)
* Telegram docs : [core.telegram.org/method/messages.getEmojiStickers](https://core.telegram.org/method/messages.getEmojiStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.AllStickers`](../../type/messages.AllStickers/README.md)

Constructors that can be returned : [`messages.allStickersNotModified`](../../constructor/messages.allStickersNotModified/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md)

## Related

[`messages.getEmojiStickerGroups`](../../method/messages.getEmojiStickerGroups/README.md) , [`messages.getFeaturedEmojiStickers`](../../method/messages.getFeaturedEmojiStickers/README.md) , [`messages.searchEmojiStickerSets`](../../method/messages.searchEmojiStickerSets/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiGroups`](../../method/messages.getEmojiGroups/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Added
