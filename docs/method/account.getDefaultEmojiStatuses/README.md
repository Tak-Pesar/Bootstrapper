[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getDefaultEmojiStatuses

# account.getDefaultEmojiStatuses

Get a list of default suggested emoji statuses

```tl
account.getDefaultEmojiStatuses#d6753386 hash:long = account.EmojiStatuses;
```

* ID : `#d6753386`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getDefaultEmojiStatuses/](https://tl.liveproto.dev/method/account.getDefaultEmojiStatuses/)
* Telegram docs : [core.telegram.org/method/account.getDefaultEmojiStatuses](https://core.telegram.org/method/account.getDefaultEmojiStatuses)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`account.EmojiStatuses`](../../type/account.EmojiStatuses/README.md)

Constructors that can be returned : [`account.emojiStatusesNotModified`](../../constructor/account.emojiStatusesNotModified/README.md) , [`account.emojiStatuses`](../../constructor/account.emojiStatuses/README.md)

## Related

[`account.getChannelDefaultEmojiStatuses`](../../method/account.getChannelDefaultEmojiStatuses/README.md) , [`account.getCollectibleEmojiStatuses`](../../method/account.getCollectibleEmojiStatuses/README.md) , [`account.getDefaultBackgroundEmojis`](../../method/account.getDefaultBackgroundEmojis/README.md) , [`account.getRecentEmojiStatuses`](../../method/account.getRecentEmojiStatuses/README.md) , [`account.getDefaultGroupPhotoEmojis`](../../method/account.getDefaultGroupPhotoEmojis/README.md) , [`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md) , [`account.clearRecentEmojiStatuses`](../../method/account.clearRecentEmojiStatuses/README.md) , [`account.getChannelRestrictedStatusEmojis`](../../method/account.getChannelRestrictedStatusEmojis/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
