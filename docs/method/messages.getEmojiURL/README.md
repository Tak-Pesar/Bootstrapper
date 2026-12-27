[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getEmojiURL

# messages.getEmojiURL

Returns an HTTP URL which can be used to automatically log in into translation platform and suggest new emoji keywords . The URL will be valid for 30 seconds after generation

```tl
messages.getEmojiURL#d5b10c26 lang_code:string = EmojiURL;
```

* ID : `#d5b10c26`
* Schema : API , Layer 233
* Added : [Layer 97](../../layer/97/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getEmojiURL/](https://tl.liveproto.dev/method/messages.getEmojiURL/)
* Telegram docs : [core.telegram.org/method/messages.getEmojiURL](https://core.telegram.org/method/messages.getEmojiURL)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_code` | `string` | Required | Language code for which the emoji keywords will be suggested |

## Result

[`EmojiURL`](../../type/EmojiURL/README.md)

Constructors that can be returned : [`emojiURL`](../../constructor/emojiURL/README.md)

## Related

[`messages.getEmojiGroups`](../../method/messages.getEmojiGroups/README.md) , [`messages.getEmojiKeywords`](../../method/messages.getEmojiKeywords/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getCustomEmojiDocuments`](../../method/messages.getCustomEmojiDocuments/README.md) , [`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md) , [`messages.getEmojiKeywordsDifference`](../../method/messages.getEmojiKeywordsDifference/README.md) , [`messages.getEmojiKeywordsLanguages`](../../method/messages.getEmojiKeywordsLanguages/README.md) , [`messages.getEmojiStatusGroups`](../../method/messages.getEmojiStatusGroups/README.md)

## Layer history

* [Layer 97](../../layer/97/README.md) : Added
