[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getChannelRestrictedStatusEmojis

# account.getChannelRestrictedStatusEmojis

Returns fetch the full list of custom emoji IDs that cannot be used in channel emoji statuses

```tl
account.getChannelRestrictedStatusEmojis#35a9e0d5 hash:long = EmojiList;
```

* ID : `#35a9e0d5`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getChannelRestrictedStatusEmojis/](https://tl.liveproto.dev/method/account.getChannelRestrictedStatusEmojis/)
* Telegram docs : [core.telegram.org/method/account.getChannelRestrictedStatusEmojis](https://core.telegram.org/method/account.getChannelRestrictedStatusEmojis)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`EmojiList`](../../type/EmojiList/README.md)

Constructors that can be returned : [`emojiListNotModified`](../../constructor/emojiListNotModified/README.md) , [`emojiList`](../../constructor/emojiList/README.md)

## Related

[`account.getChannelDefaultEmojiStatuses`](../../method/account.getChannelDefaultEmojiStatuses/README.md) , [`account.updateEmojiStatus`](../../method/account.updateEmojiStatus/README.md) , [`account.getCollectibleEmojiStatuses`](../../method/account.getCollectibleEmojiStatuses/README.md) , [`account.getDefaultBackgroundEmojis`](../../method/account.getDefaultBackgroundEmojis/README.md) , [`account.getDefaultEmojiStatuses`](../../method/account.getDefaultEmojiStatuses/README.md) , [`account.getRecentEmojiStatuses`](../../method/account.getRecentEmojiStatuses/README.md) , [`account.getDefaultGroupPhotoEmojis`](../../method/account.getDefaultGroupPhotoEmojis/README.md) , [`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
