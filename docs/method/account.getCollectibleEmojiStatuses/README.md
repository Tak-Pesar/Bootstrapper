[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getCollectibleEmojiStatuses

# account.getCollectibleEmojiStatuses

Obtain a list of emoji statuses for owned or hosted collectible gifts

```tl
account.getCollectibleEmojiStatuses#2e7b4543 hash:long = account.EmojiStatuses;
```

* ID : `#2e7b4543`
* Schema : API , Layer 233
* Added : [Layer 198](../../layer/198/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getCollectibleEmojiStatuses/](https://tl.liveproto.dev/method/account.getCollectibleEmojiStatuses/)
* Telegram docs : [core.telegram.org/method/account.getCollectibleEmojiStatuses](https://core.telegram.org/method/account.getCollectibleEmojiStatuses)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash for pagination |

## Result

[`account.EmojiStatuses`](../../type/account.EmojiStatuses/README.md)

Constructors that can be returned : [`account.emojiStatusesNotModified`](../../constructor/account.emojiStatusesNotModified/README.md) , [`account.emojiStatuses`](../../constructor/account.emojiStatuses/README.md)

## Related

[`account.getDefaultEmojiStatuses`](../../method/account.getDefaultEmojiStatuses/README.md) , [`account.getRecentEmojiStatuses`](../../method/account.getRecentEmojiStatuses/README.md) , [`account.getChannelDefaultEmojiStatuses`](../../method/account.getChannelDefaultEmojiStatuses/README.md) , [`account.clearRecentEmojiStatuses`](../../method/account.clearRecentEmojiStatuses/README.md) , [`account.getDefaultBackgroundEmojis`](../../method/account.getDefaultBackgroundEmojis/README.md) , [`account.getChannelRestrictedStatusEmojis`](../../method/account.getChannelRestrictedStatusEmojis/README.md) , [`account.getDefaultGroupPhotoEmojis`](../../method/account.getDefaultGroupPhotoEmojis/README.md) , [`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Added
