[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getDefaultProfilePhotoEmojis

# account.getDefaultProfilePhotoEmojis

Get a set of suggested custom emoji stickers that can be used as profile picture

```tl
account.getDefaultProfilePhotoEmojis#e2750328 hash:long = EmojiList;
```

* ID : `#e2750328`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getDefaultProfilePhotoEmojis/](https://tl.liveproto.dev/method/account.getDefaultProfilePhotoEmojis/)
* Telegram docs : [core.telegram.org/method/account.getDefaultProfilePhotoEmojis](https://core.telegram.org/method/account.getDefaultProfilePhotoEmojis)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`EmojiList`](../../type/EmojiList/README.md)

Constructors that can be returned : [`emojiListNotModified`](../../constructor/emojiListNotModified/README.md) , [`emojiList`](../../constructor/emojiList/README.md)

## Related

[`account.getDefaultGroupPhotoEmojis`](../../method/account.getDefaultGroupPhotoEmojis/README.md) , [`account.getDefaultBackgroundEmojis`](../../method/account.getDefaultBackgroundEmojis/README.md) , [`account.getDefaultEmojiStatuses`](../../method/account.getDefaultEmojiStatuses/README.md) , [`account.getChannelDefaultEmojiStatuses`](../../method/account.getChannelDefaultEmojiStatuses/README.md) , [`account.reportProfilePhoto`](../../method/account.reportProfilePhoto/README.md) , [`account.getCollectibleEmojiStatuses`](../../method/account.getCollectibleEmojiStatuses/README.md) , [`account.getRecentEmojiStatuses`](../../method/account.getRecentEmojiStatuses/README.md) , [`account.getChannelRestrictedStatusEmojis`](../../method/account.getChannelRestrictedStatusEmojis/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
