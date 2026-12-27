[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / searchCustomEmoji

# messages.searchCustomEmoji

Look for custom emojis associated to a UTF8 emoji

```tl
messages.searchCustomEmoji#2c11c0d7 emoticon:string hash:long = EmojiList;
```

* ID : `#2c11c0d7`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.searchCustomEmoji/](https://tl.liveproto.dev/method/messages.searchCustomEmoji/)
* Telegram docs : [core.telegram.org/method/messages.searchCustomEmoji](https://core.telegram.org/method/messages.searchCustomEmoji)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `emoticon` | `string` | Required | The emoji |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`EmojiList`](../../type/EmojiList/README.md)

Constructors that can be returned : [`emojiListNotModified`](../../constructor/emojiListNotModified/README.md) , [`emojiList`](../../constructor/emojiList/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `EMOTICON_EMPTY` | The emoji is empty |

## Related

[`messages.getCustomEmojiDocuments`](../../method/messages.getCustomEmojiDocuments/README.md) , [`messages.searchEmojiStickerSets`](../../method/messages.searchEmojiStickerSets/README.md) , [`messages.getEmojiGroups`](../../method/messages.getEmojiGroups/README.md) , [`messages.getEmojiKeywords`](../../method/messages.getEmojiKeywords/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getEmojiURL`](../../method/messages.getEmojiURL/README.md) , [`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md) , [`messages.getEmojiKeywordsDifference`](../../method/messages.getEmojiKeywordsDifference/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
