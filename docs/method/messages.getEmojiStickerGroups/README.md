[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getEmojiStickerGroups

# messages.getEmojiStickerGroups

Represents a list of emoji categories, to be used when choosing a sticker

```tl
messages.getEmojiStickerGroups#1dd840f5 hash:int = messages.EmojiGroups;
```

* ID : `#1dd840f5`
* Schema : API , Layer 233
* Added : [Layer 179](../../layer/179/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getEmojiStickerGroups/](https://tl.liveproto.dev/method/messages.getEmojiStickerGroups/)
* Telegram docs : [core.telegram.org/method/messages.getEmojiStickerGroups](https://core.telegram.org/method/messages.getEmojiStickerGroups)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Result

[`messages.EmojiGroups`](../../type/messages.EmojiGroups/README.md)

Constructors that can be returned : [`messages.emojiGroupsNotModified`](../../constructor/messages.emojiGroupsNotModified/README.md) , [`messages.emojiGroups`](../../constructor/messages.emojiGroups/README.md)

## Related

[`messages.getEmojiGroups`](../../method/messages.getEmojiGroups/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getEmojiStatusGroups`](../../method/messages.getEmojiStatusGroups/README.md) , [`messages.getFeaturedEmojiStickers`](../../method/messages.getFeaturedEmojiStickers/README.md) , [`messages.getEmojiProfilePhotoGroups`](../../method/messages.getEmojiProfilePhotoGroups/README.md) , [`messages.searchEmojiStickerSets`](../../method/messages.searchEmojiStickerSets/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md)

## Layer history

* [Layer 179](../../layer/179/README.md) : Added
