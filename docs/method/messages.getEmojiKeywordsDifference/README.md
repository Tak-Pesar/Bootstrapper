[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getEmojiKeywordsDifference

# messages.getEmojiKeywordsDifference

Get changed emoji keywords

```tl
messages.getEmojiKeywordsDifference#1508b6af lang_code:string from_version:int = EmojiKeywordsDifference;
```

* ID : `#1508b6af`
* Schema : API , Layer 233
* Added : [Layer 97](../../layer/97/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getEmojiKeywordsDifference/](https://tl.liveproto.dev/method/messages.getEmojiKeywordsDifference/)
* Telegram docs : [core.telegram.org/method/messages.getEmojiKeywordsDifference](https://core.telegram.org/method/messages.getEmojiKeywordsDifference)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_code` | `string` | Required | Language code |
| `from_version` | `int` | Required | Previous stored emoji keyword list version |

## Result

[`EmojiKeywordsDifference`](../../type/EmojiKeywordsDifference/README.md)

Constructors that can be returned : [`emojiKeywordsDifference`](../../constructor/emojiKeywordsDifference/README.md)

## Related

[`messages.getEmojiKeywords`](../../method/messages.getEmojiKeywords/README.md) , [`messages.getEmojiKeywordsLanguages`](../../method/messages.getEmojiKeywordsLanguages/README.md) , [`messages.getEmojiGroups`](../../method/messages.getEmojiGroups/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getEmojiURL`](../../method/messages.getEmojiURL/README.md) , [`messages.getCustomEmojiDocuments`](../../method/messages.getCustomEmojiDocuments/README.md) , [`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md) , [`messages.getEmojiStatusGroups`](../../method/messages.getEmojiStatusGroups/README.md)

## Layer history

* [Layer 97](../../layer/97/README.md) : Added
