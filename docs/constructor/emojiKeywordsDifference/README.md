[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / emojiKeywordsDifference

# emojiKeywordsDifference

Changes to emoji keywords

```tl
emojiKeywordsDifference#5cc761bd lang_code:string from_version:int version:int keywords:Vector<EmojiKeyword> = EmojiKeywordsDifference;
```

* ID : `#5cc761bd`
* Schema : API , Layer 233
* Added : [Layer 97](../../layer/97/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/emojiKeywordsDifference/](https://tl.liveproto.dev/constructor/emojiKeywordsDifference/)
* Telegram docs : [core.telegram.org/constructor/emojiKeywordsDifference](https://core.telegram.org/constructor/emojiKeywordsDifference)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_code` | `string` | Required | Language code for keywords |
| `from_version` | `int` | Required | Previous emoji keyword list version |
| `version` | `int` | Required | Current version of emoji keyword list |
| `keywords` | `Vector<`[`EmojiKeyword`](../../type/EmojiKeyword/README.md)`>` | Required | Emojis associated to keywords |

## Type

[`EmojiKeywordsDifference`](../../type/EmojiKeywordsDifference/README.md)

## Related

[`emojiKeyword`](../../constructor/emojiKeyword/README.md) , [`emojiKeywordDeleted`](../../constructor/emojiKeywordDeleted/README.md) , [`emojiGroup`](../../constructor/emojiGroup/README.md) , [`emojiLanguage`](../../constructor/emojiLanguage/README.md) , [`emojiList`](../../constructor/emojiList/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`emojiURL`](../../constructor/emojiURL/README.md) , [`reactionEmoji`](../../constructor/reactionEmoji/README.md)

## Layer history

* [Layer 97](../../layer/97/README.md) : Added
