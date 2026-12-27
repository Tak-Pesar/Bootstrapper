[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / EmojiList

# EmojiList

Represents a list of custom emojis

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/EmojiList/](https://tl.liveproto.dev/type/EmojiList/)
* Telegram docs : [core.telegram.org/type/EmojiList](https://core.telegram.org/type/EmojiList)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`emojiListNotModified`](../../constructor/emojiListNotModified/README.md) | `#481eadfa` | The list of custom emojis hasn't changed |
| [`emojiList`](../../constructor/emojiList/README.md) | `#7a1e11d1` | Represents a list of custom emojis |

## Signature

```tl
emojiListNotModified#481eadfa = EmojiList;
emojiList#7a1e11d1 hash:long document_id:Vector<long> = EmojiList;
```

## Used by

### Returned by 5

[`account.getChannelRestrictedStatusEmojis`](../../method/account.getChannelRestrictedStatusEmojis/README.md) , [`account.getDefaultBackgroundEmojis`](../../method/account.getDefaultBackgroundEmojis/README.md) , [`account.getDefaultGroupPhotoEmojis`](../../method/account.getDefaultGroupPhotoEmojis/README.md) , [`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md) , [`messages.searchCustomEmoji`](../../method/messages.searchCustomEmoji/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
