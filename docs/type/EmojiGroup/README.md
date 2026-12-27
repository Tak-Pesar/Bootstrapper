[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / EmojiGroup

# EmojiGroup

Represents an emoji category

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/EmojiGroup/](https://tl.liveproto.dev/type/EmojiGroup/)
* Telegram docs : [core.telegram.org/type/EmojiGroup](https://core.telegram.org/type/EmojiGroup)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`emojiGroup`](../../constructor/emojiGroup/README.md) | `#7a9abda9` | Represents an emoji category |
| [`emojiGroupGreeting`](../../constructor/emojiGroupGreeting/README.md) | `#80d26cc7` | Represents an emoji category, that should be moved to the top of the list when choosing a sticker for a business introduction |
| [`emojiGroupPremium`](../../constructor/emojiGroupPremium/README.md) | `#093bcf34` | An emoji category, used to select all Premium-only stickers (i.e. those with a Premium effect )/Premium-only custom emojis (i.e. those where the docu… |

## Signature

```tl
emojiGroup#7a9abda9 title:string icon_emoji_id:long emoticons:Vector<string> = EmojiGroup;
emojiGroupGreeting#80d26cc7 title:string icon_emoji_id:long emoticons:Vector<string> = EmojiGroup;
emojiGroupPremium#93bcf34 title:string icon_emoji_id:long = EmojiGroup;
```

## Used by

### Contained in 1

[`messages.emojiGroups`](../../constructor/messages.emojiGroups/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
