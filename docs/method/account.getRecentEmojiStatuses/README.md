[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getRecentEmojiStatuses

# account.getRecentEmojiStatuses

Get recently used emoji statuses

```tl
account.getRecentEmojiStatuses#f578105 hash:long = account.EmojiStatuses;
```

* ID : `#0f578105`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getRecentEmojiStatuses/](https://tl.liveproto.dev/method/account.getRecentEmojiStatuses/)
* Telegram docs : [core.telegram.org/method/account.getRecentEmojiStatuses](https://core.telegram.org/method/account.getRecentEmojiStatuses)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`account.EmojiStatuses`](../../type/account.EmojiStatuses/README.md)

Constructors that can be returned : [`account.emojiStatusesNotModified`](../../constructor/account.emojiStatusesNotModified/README.md) , [`account.emojiStatuses`](../../constructor/account.emojiStatuses/README.md)

## Related

[`account.clearRecentEmojiStatuses`](../../method/account.clearRecentEmojiStatuses/README.md) , [`account.getCollectibleEmojiStatuses`](../../method/account.getCollectibleEmojiStatuses/README.md) , [`account.getDefaultEmojiStatuses`](../../method/account.getDefaultEmojiStatuses/README.md) , [`account.getChannelDefaultEmojiStatuses`](../../method/account.getChannelDefaultEmojiStatuses/README.md) , [`account.getDefaultBackgroundEmojis`](../../method/account.getDefaultBackgroundEmojis/README.md) , [`account.getChannelRestrictedStatusEmojis`](../../method/account.getChannelRestrictedStatusEmojis/README.md) , [`account.getDefaultGroupPhotoEmojis`](../../method/account.getDefaultGroupPhotoEmojis/README.md) , [`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
