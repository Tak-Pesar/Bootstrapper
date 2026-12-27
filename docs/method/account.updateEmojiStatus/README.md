[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateEmojiStatus

# account.updateEmojiStatus

Set an emoji status

```tl
account.updateEmojiStatus#fbd3de6b emoji_status:EmojiStatus = Bool;
```

* ID : `#fbd3de6b`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateEmojiStatus/](https://tl.liveproto.dev/method/account.updateEmojiStatus/)
* Telegram docs : [core.telegram.org/method/account.updateEmojiStatus](https://core.telegram.org/method/account.updateEmojiStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `emoji_status` | [`EmojiStatus`](../../type/EmojiStatus/README.md) | Required | Emoji status to set |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `COLLECTIBLE_INVALID` | The specified collectible is invalid |
| 400 | `DOCUMENT_INVALID` | The specified document is invalid |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Related

[`account.getChannelRestrictedStatusEmojis`](../../method/account.getChannelRestrictedStatusEmojis/README.md) , [`account.updateStatus`](../../method/account.updateStatus/README.md) , [`account.clearRecentEmojiStatuses`](../../method/account.clearRecentEmojiStatuses/README.md) , [`account.getCollectibleEmojiStatuses`](../../method/account.getCollectibleEmojiStatuses/README.md) , [`account.getDefaultBackgroundEmojis`](../../method/account.getDefaultBackgroundEmojis/README.md) , [`account.getDefaultEmojiStatuses`](../../method/account.getDefaultEmojiStatuses/README.md) , [`account.getRecentEmojiStatuses`](../../method/account.getRecentEmojiStatuses/README.md) , [`account.getChannelDefaultEmojiStatuses`](../../method/account.getChannelDefaultEmojiStatuses/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
