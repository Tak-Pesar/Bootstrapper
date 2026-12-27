[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateStatus

# account.updateStatus

Updates online user status

```tl
account.updateStatus#6628562c offline:Bool = Bool;
```

* ID : `#6628562c`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateStatus/](https://tl.liveproto.dev/method/account.updateStatus/)
* Telegram docs : [core.telegram.org/method/account.updateStatus](https://core.telegram.org/method/account.updateStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offline` | [`Bool`](../../type/Bool/README.md) | Required | If ([boolTrue](../../constructor/boolTrue/README.md)) is transmitted, user status will change to ([userStatusOffline](../../constructor/userStatusOffline/README.md)) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.updateEmojiStatus`](../../method/account.updateEmojiStatus/README.md) , [`account.getChannelRestrictedStatusEmojis`](../../method/account.getChannelRestrictedStatusEmojis/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
