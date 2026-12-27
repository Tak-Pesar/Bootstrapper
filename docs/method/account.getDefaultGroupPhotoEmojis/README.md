[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getDefaultGroupPhotoEmojis

# account.getDefaultGroupPhotoEmojis

Get a set of suggested custom emoji stickers that can be used as group picture

```tl
account.getDefaultGroupPhotoEmojis#915860ae hash:long = EmojiList;
```

* ID : `#915860ae`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getDefaultGroupPhotoEmojis/](https://tl.liveproto.dev/method/account.getDefaultGroupPhotoEmojis/)
* Telegram docs : [core.telegram.org/method/account.getDefaultGroupPhotoEmojis](https://core.telegram.org/method/account.getDefaultGroupPhotoEmojis)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`EmojiList`](../../type/EmojiList/README.md)

Constructors that can be returned : [`emojiListNotModified`](../../constructor/emojiListNotModified/README.md) , [`emojiList`](../../constructor/emojiList/README.md)

## Related

[`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md) , [`account.getDefaultBackgroundEmojis`](../../method/account.getDefaultBackgroundEmojis/README.md) , [`account.getDefaultEmojiStatuses`](../../method/account.getDefaultEmojiStatuses/README.md) , [`account.getChannelDefaultEmojiStatuses`](../../method/account.getChannelDefaultEmojiStatuses/README.md) , [`account.getCollectibleEmojiStatuses`](../../method/account.getCollectibleEmojiStatuses/README.md) , [`account.getRecentEmojiStatuses`](../../method/account.getRecentEmojiStatuses/README.md) , [`account.getChannelRestrictedStatusEmojis`](../../method/account.getChannelRestrictedStatusEmojis/README.md) , [`account.reportProfilePhoto`](../../method/account.reportProfilePhoto/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
