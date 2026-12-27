[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getChannelDefaultEmojiStatuses

# account.getChannelDefaultEmojiStatuses

Get a list of default suggested channel emoji statuses

```tl
account.getChannelDefaultEmojiStatuses#7727a7d5 hash:long = account.EmojiStatuses;
```

* ID : `#7727a7d5`
* Schema : API , Layer 233
* Added : [Layer 169](../../layer/169/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getChannelDefaultEmojiStatuses/](https://tl.liveproto.dev/method/account.getChannelDefaultEmojiStatuses/)
* Telegram docs : [core.telegram.org/method/account.getChannelDefaultEmojiStatuses](https://core.telegram.org/method/account.getChannelDefaultEmojiStatuses)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`account.EmojiStatuses`](../../type/account.EmojiStatuses/README.md)

Constructors that can be returned : [`account.emojiStatusesNotModified`](../../constructor/account.emojiStatusesNotModified/README.md) , [`account.emojiStatuses`](../../constructor/account.emojiStatuses/README.md)

## Related

[`account.getDefaultEmojiStatuses`](../../method/account.getDefaultEmojiStatuses/README.md) , [`account.getCollectibleEmojiStatuses`](../../method/account.getCollectibleEmojiStatuses/README.md) , [`account.getDefaultBackgroundEmojis`](../../method/account.getDefaultBackgroundEmojis/README.md) , [`account.getRecentEmojiStatuses`](../../method/account.getRecentEmojiStatuses/README.md) , [`account.getChannelRestrictedStatusEmojis`](../../method/account.getChannelRestrictedStatusEmojis/README.md) , [`account.getDefaultGroupPhotoEmojis`](../../method/account.getDefaultGroupPhotoEmojis/README.md) , [`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md) , [`account.clearRecentEmojiStatuses`](../../method/account.clearRecentEmojiStatuses/README.md)

## Layer history

* [Layer 169](../../layer/169/README.md) : Added
