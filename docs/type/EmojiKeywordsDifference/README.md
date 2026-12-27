[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / EmojiKeywordsDifference

# EmojiKeywordsDifference

New emoji keywords

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/EmojiKeywordsDifference/](https://tl.liveproto.dev/type/EmojiKeywordsDifference/)
* Telegram docs : [core.telegram.org/type/EmojiKeywordsDifference](https://core.telegram.org/type/EmojiKeywordsDifference)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`emojiKeywordsDifference`](../../constructor/emojiKeywordsDifference/README.md) | `#5cc761bd` | Changes to emoji keywords |

## Signature

```tl
emojiKeywordsDifference#5cc761bd lang_code:string from_version:int version:int keywords:Vector<EmojiKeyword> = EmojiKeywordsDifference;
```

## Used by

### Returned by 2

[`messages.getEmojiKeywords`](../../method/messages.getEmojiKeywords/README.md) , [`messages.getEmojiKeywordsDifference`](../../method/messages.getEmojiKeywordsDifference/README.md)

## Layer history

* [Layer 97](../../layer/97/README.md) : Added
