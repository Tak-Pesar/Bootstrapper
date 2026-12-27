[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getEmojiKeywords

# messages.getEmojiKeywords

Get localized emoji keywords

```tl
messages.getEmojiKeywords#35a0e062 lang_code:string = EmojiKeywordsDifference;
```

* ID : `#35a0e062`
* Schema : API , Layer 233
* Added : [Layer 97](../../layer/97/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getEmojiKeywords/](https://tl.liveproto.dev/method/messages.getEmojiKeywords/)
* Telegram docs : [core.telegram.org/method/messages.getEmojiKeywords](https://core.telegram.org/method/messages.getEmojiKeywords)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_code` | `string` | Required | Language code |

## Result

[`EmojiKeywordsDifference`](../../type/EmojiKeywordsDifference/README.md)

Constructors that can be returned : [`emojiKeywordsDifference`](../../constructor/emojiKeywordsDifference/README.md)

## Related

[`messages.getEmojiKeywordsDifference`](../../method/messages.getEmojiKeywordsDifference/README.md) , [`messages.getEmojiKeywordsLanguages`](../../method/messages.getEmojiKeywordsLanguages/README.md) , [`messages.getEmojiGroups`](../../method/messages.getEmojiGroups/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getEmojiURL`](../../method/messages.getEmojiURL/README.md) , [`messages.getCustomEmojiDocuments`](../../method/messages.getCustomEmojiDocuments/README.md) , [`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md) , [`messages.getEmojiStatusGroups`](../../method/messages.getEmojiStatusGroups/README.md)

## Layer history

* [Layer 97](../../layer/97/README.md) : Added
