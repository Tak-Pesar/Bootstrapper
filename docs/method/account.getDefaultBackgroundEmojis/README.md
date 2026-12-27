[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getDefaultBackgroundEmojis

# account.getDefaultBackgroundEmojis

Get a set of suggested custom emoji stickers that can be used in an accent color pattern

```tl
account.getDefaultBackgroundEmojis#a60ab9ce hash:long = EmojiList;
```

* ID : `#a60ab9ce`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getDefaultBackgroundEmojis/](https://tl.liveproto.dev/method/account.getDefaultBackgroundEmojis/)
* Telegram docs : [core.telegram.org/method/account.getDefaultBackgroundEmojis](https://core.telegram.org/method/account.getDefaultBackgroundEmojis)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`EmojiList`](../../type/EmojiList/README.md)

Constructors that can be returned : [`emojiListNotModified`](../../constructor/emojiListNotModified/README.md) , [`emojiList`](../../constructor/emojiList/README.md)

## Related

[`account.getDefaultEmojiStatuses`](../../method/account.getDefaultEmojiStatuses/README.md) , [`account.getChannelDefaultEmojiStatuses`](../../method/account.getChannelDefaultEmojiStatuses/README.md) , [`account.getDefaultGroupPhotoEmojis`](../../method/account.getDefaultGroupPhotoEmojis/README.md) , [`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md) , [`account.getCollectibleEmojiStatuses`](../../method/account.getCollectibleEmojiStatuses/README.md) , [`account.getRecentEmojiStatuses`](../../method/account.getRecentEmojiStatuses/README.md) , [`account.getChannelRestrictedStatusEmojis`](../../method/account.getChannelRestrictedStatusEmojis/README.md) , [`account.updateEmojiStatus`](../../method/account.updateEmojiStatus/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
