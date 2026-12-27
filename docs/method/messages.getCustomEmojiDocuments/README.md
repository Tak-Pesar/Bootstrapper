[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getCustomEmojiDocuments

# messages.getCustomEmojiDocuments

Fetch custom emoji stickers

```tl
messages.getCustomEmojiDocuments#d9ab0f54 document_id:Vector<long> = Vector<Document>;
```

* ID : `#d9ab0f54`
* Schema : API , Layer 233
* Added : [Layer 144](../../layer/144/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getCustomEmojiDocuments/](https://tl.liveproto.dev/method/messages.getCustomEmojiDocuments/)
* Telegram docs : [core.telegram.org/method/messages.getCustomEmojiDocuments](https://core.telegram.org/method/messages.getCustomEmojiDocuments)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `document_id` | `Vector<long>` | Required | Custom emoji IDs from a [messageEntityCustomEmoji](../../constructor/messageEntityCustomEmoji/README.md) |

## Result

`Vector<`[`Document`](../../type/Document/README.md)`>`

Constructors that can be returned : [`documentEmpty`](../../constructor/documentEmpty/README.md) , [`document`](../../constructor/document/README.md)

## Related

[`messages.searchCustomEmoji`](../../method/messages.searchCustomEmoji/README.md) , [`messages.getEmojiGroups`](../../method/messages.getEmojiGroups/README.md) , [`messages.getEmojiKeywords`](../../method/messages.getEmojiKeywords/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getEmojiURL`](../../method/messages.getEmojiURL/README.md) , [`messages.getDocumentByHash`](../../method/messages.getDocumentByHash/README.md) , [`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md) , [`messages.getEmojiKeywordsDifference`](../../method/messages.getEmojiKeywordsDifference/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Added
