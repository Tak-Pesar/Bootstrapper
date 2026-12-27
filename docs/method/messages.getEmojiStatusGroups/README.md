[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getEmojiStatusGroups

# messages.getEmojiStatusGroups

Represents a list of emoji categories, to be used when selecting custom emojis to set as custom emoji status

```tl
messages.getEmojiStatusGroups#2ecd56cd hash:int = messages.EmojiGroups;
```

* ID : `#2ecd56cd`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getEmojiStatusGroups/](https://tl.liveproto.dev/method/messages.getEmojiStatusGroups/)
* Telegram docs : [core.telegram.org/method/messages.getEmojiStatusGroups](https://core.telegram.org/method/messages.getEmojiStatusGroups)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Result

[`messages.EmojiGroups`](../../type/messages.EmojiGroups/README.md)

Constructors that can be returned : [`messages.emojiGroupsNotModified`](../../constructor/messages.emojiGroupsNotModified/README.md) , [`messages.emojiGroups`](../../constructor/messages.emojiGroups/README.md)

## Related

[`messages.getEmojiGroups`](../../method/messages.getEmojiGroups/README.md) , [`messages.getEmojiStickerGroups`](../../method/messages.getEmojiStickerGroups/README.md) , [`messages.getEmojiProfilePhotoGroups`](../../method/messages.getEmojiProfilePhotoGroups/README.md) , [`messages.getEmojiKeywords`](../../method/messages.getEmojiKeywords/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getEmojiURL`](../../method/messages.getEmojiURL/README.md) , [`messages.getCustomEmojiDocuments`](../../method/messages.getCustomEmojiDocuments/README.md) , [`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
