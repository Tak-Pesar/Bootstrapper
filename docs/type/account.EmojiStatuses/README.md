[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / EmojiStatuses

# account.EmojiStatuses

A list of emoji statuses

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.EmojiStatuses/](https://tl.liveproto.dev/type/account.EmojiStatuses/)
* Telegram docs : [core.telegram.org/type/account.EmojiStatuses](https://core.telegram.org/type/account.EmojiStatuses)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.emojiStatusesNotModified`](../../constructor/account.emojiStatusesNotModified/README.md) | `#d08ce645` | The server-side list of emoji statuses hasn't changed |
| [`account.emojiStatuses`](../../constructor/account.emojiStatuses/README.md) | `#90c467d1` | A list of emoji statuses |

## Signature

```tl
account.emojiStatusesNotModified#d08ce645 = account.EmojiStatuses;
account.emojiStatuses#90c467d1 hash:long statuses:Vector<EmojiStatus> = account.EmojiStatuses;
```

## Used by

### Returned by 4

[`account.getChannelDefaultEmojiStatuses`](../../method/account.getChannelDefaultEmojiStatuses/README.md) , [`account.getCollectibleEmojiStatuses`](../../method/account.getCollectibleEmojiStatuses/README.md) , [`account.getDefaultEmojiStatuses`](../../method/account.getDefaultEmojiStatuses/README.md) , [`account.getRecentEmojiStatuses`](../../method/account.getRecentEmojiStatuses/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
