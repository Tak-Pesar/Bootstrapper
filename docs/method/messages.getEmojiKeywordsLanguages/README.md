[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getEmojiKeywordsLanguages

# messages.getEmojiKeywordsLanguages

Obtain a list of related languages that must be used when fetching emoji keyword lists

```tl
messages.getEmojiKeywordsLanguages#4e9963b2 lang_codes:Vector<string> = Vector<EmojiLanguage>;
```

* ID : `#4e9963b2`
* Schema : API , Layer 233
* Added : [Layer 98](../../layer/98/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getEmojiKeywordsLanguages/](https://tl.liveproto.dev/method/messages.getEmojiKeywordsLanguages/)
* Telegram docs : [core.telegram.org/method/messages.getEmojiKeywordsLanguages](https://core.telegram.org/method/messages.getEmojiKeywordsLanguages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_codes` | `Vector<string>` | Required | The user's language codes |

## Result

`Vector<`[`EmojiLanguage`](../../type/EmojiLanguage/README.md)`>`

Constructors that can be returned : [`emojiLanguage`](../../constructor/emojiLanguage/README.md)

## Related

[`messages.getEmojiKeywords`](../../method/messages.getEmojiKeywords/README.md) , [`messages.getEmojiKeywordsDifference`](../../method/messages.getEmojiKeywordsDifference/README.md) , [`messages.getEmojiGroups`](../../method/messages.getEmojiGroups/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getEmojiURL`](../../method/messages.getEmojiURL/README.md) , [`messages.getCustomEmojiDocuments`](../../method/messages.getCustomEmojiDocuments/README.md) , [`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md) , [`messages.getEmojiStatusGroups`](../../method/messages.getEmojiStatusGroups/README.md)

## Layer history

* [Layer 98](../../layer/98/README.md) : Added
