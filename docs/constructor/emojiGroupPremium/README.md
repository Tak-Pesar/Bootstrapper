[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / emojiGroupPremium

# emojiGroupPremium

An emoji category, used to select all Premium-only stickers (i.e. those with a Premium effect )/Premium-only custom emojis (i.e. those where the [documentAttributeCustomEmoji](../../constructor/documentAttributeCustomEmoji/README.md).free flag is not set)

```tl
emojiGroupPremium#93bcf34 title:string icon_emoji_id:long = EmojiGroup;
```

* ID : `#093bcf34`
* Schema : API , Layer 233
* Added : [Layer 179](../../layer/179/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/emojiGroupPremium/](https://tl.liveproto.dev/constructor/emojiGroupPremium/)
* Telegram docs : [core.telegram.org/constructor/emojiGroupPremium](https://core.telegram.org/constructor/emojiGroupPremium)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `title` | `string` | Required | Category name, i.e. "Animals", "Flags", "Faces" and so on |
| `icon_emoji_id` | `long` | Required | A single custom emoji used as preview for the category |

## Type

[`EmojiGroup`](../../type/EmojiGroup/README.md)

Other constructors of this type : [`emojiGroup`](../../constructor/emojiGroup/README.md) , [`emojiGroupGreeting`](../../constructor/emojiGroupGreeting/README.md)

## Related

[`emojiGroup`](../../constructor/emojiGroup/README.md) , [`emojiGroupGreeting`](../../constructor/emojiGroupGreeting/README.md) , [`emojiKeyword`](../../constructor/emojiKeyword/README.md) , [`emojiLanguage`](../../constructor/emojiLanguage/README.md) , [`emojiList`](../../constructor/emojiList/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`emojiURL`](../../constructor/emojiURL/README.md) , [`groupCall`](../../constructor/groupCall/README.md)

## Layer history

* [Layer 179](../../layer/179/README.md) : Added
