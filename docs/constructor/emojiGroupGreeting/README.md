[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / emojiGroupGreeting

# emojiGroupGreeting

Represents an emoji category, that should be moved to the top of the list when choosing a sticker for a business introduction

```tl
emojiGroupGreeting#80d26cc7 title:string icon_emoji_id:long emoticons:Vector<string> = EmojiGroup;
```

* ID : `#80d26cc7`
* Schema : API , Layer 233
* Added : [Layer 179](../../layer/179/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/emojiGroupGreeting/](https://tl.liveproto.dev/constructor/emojiGroupGreeting/)
* Telegram docs : [core.telegram.org/constructor/emojiGroupGreeting](https://core.telegram.org/constructor/emojiGroupGreeting)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `title` | `string` | Required | Category name, i.e. "Animals", "Flags", "Faces" and so on |
| `icon_emoji_id` | `long` | Required | A single custom emoji used as preview for the category |
| `emoticons` | `Vector<string>` | Required | A list of UTF-8 emojis, matching the category |

## Type

[`EmojiGroup`](../../type/EmojiGroup/README.md)

Other constructors of this type : [`emojiGroup`](../../constructor/emojiGroup/README.md) , [`emojiGroupPremium`](../../constructor/emojiGroupPremium/README.md)

## Related

[`emojiGroup`](../../constructor/emojiGroup/README.md) , [`emojiGroupPremium`](../../constructor/emojiGroupPremium/README.md) , [`emojiKeyword`](../../constructor/emojiKeyword/README.md) , [`emojiLanguage`](../../constructor/emojiLanguage/README.md) , [`emojiList`](../../constructor/emojiList/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`emojiURL`](../../constructor/emojiURL/README.md) , [`groupCall`](../../constructor/groupCall/README.md)

## Layer history

* [Layer 179](../../layer/179/README.md) : Added
