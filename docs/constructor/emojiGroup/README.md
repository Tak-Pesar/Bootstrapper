[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / emojiGroup

# emojiGroup

Represents an emoji category

```tl
emojiGroup#7a9abda9 title:string icon_emoji_id:long emoticons:Vector<string> = EmojiGroup;
```

* ID : `#7a9abda9`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/emojiGroup/](https://tl.liveproto.dev/constructor/emojiGroup/)
* Telegram docs : [core.telegram.org/constructor/emojiGroup](https://core.telegram.org/constructor/emojiGroup)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `title` | `string` | Required | Category name, i.e. "Animals", "Flags", "Faces" and so on |
| `icon_emoji_id` | `long` | Required | A single custom emoji used as preview for the category |
| `emoticons` | `Vector<string>` | Required | A list of UTF-8 emojis, matching the category |

## Type

[`EmojiGroup`](../../type/EmojiGroup/README.md)

Other constructors of this type : [`emojiGroupGreeting`](../../constructor/emojiGroupGreeting/README.md) , [`emojiGroupPremium`](../../constructor/emojiGroupPremium/README.md)

## Related

[`emojiGroupGreeting`](../../constructor/emojiGroupGreeting/README.md) , [`emojiGroupPremium`](../../constructor/emojiGroupPremium/README.md) , [`emojiKeyword`](../../constructor/emojiKeyword/README.md) , [`emojiLanguage`](../../constructor/emojiLanguage/README.md) , [`emojiList`](../../constructor/emojiList/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`emojiURL`](../../constructor/emojiURL/README.md) , [`groupCall`](../../constructor/groupCall/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
