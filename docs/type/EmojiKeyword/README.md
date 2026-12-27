[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / EmojiKeyword

# EmojiKeyword

Emoji keyword

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/EmojiKeyword/](https://tl.liveproto.dev/type/EmojiKeyword/)
* Telegram docs : [core.telegram.org/type/EmojiKeyword](https://core.telegram.org/type/EmojiKeyword)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`emojiKeyword`](../../constructor/emojiKeyword/README.md) | `#d5b3b9f9` | Emoji keyword |
| [`emojiKeywordDeleted`](../../constructor/emojiKeywordDeleted/README.md) | `#236df622` | Deleted emoji keyword |

## Signature

```tl
emojiKeyword#d5b3b9f9 keyword:string emoticons:Vector<string> = EmojiKeyword;
emojiKeywordDeleted#236df622 keyword:string emoticons:Vector<string> = EmojiKeyword;
```

## Used by

### Contained in 1

[`emojiKeywordsDifference`](../../constructor/emojiKeywordsDifference/README.md)

## Layer history

* [Layer 97](../../layer/97/README.md) : Added
