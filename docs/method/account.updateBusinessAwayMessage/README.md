[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateBusinessAwayMessage

# account.updateBusinessAwayMessage

Set a list of Telegram Business away messages

```tl
account.updateBusinessAwayMessage#a26a7fa5 flags:# message:flags.0?InputBusinessAwayMessage = Bool;
```

* ID : `#a26a7fa5`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateBusinessAwayMessage/](https://tl.liveproto.dev/method/account.updateBusinessAwayMessage/)
* Telegram docs : [core.telegram.org/method/account.updateBusinessAwayMessage](https://core.telegram.org/method/account.updateBusinessAwayMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `message` | [`InputBusinessAwayMessage`](../../type/InputBusinessAwayMessage/README.md) | Optional `flags.0` | Away message configuration and contents |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.updateBusinessGreetingMessage`](../../method/account.updateBusinessGreetingMessage/README.md) , [`account.updateBusinessIntro`](../../method/account.updateBusinessIntro/README.md) , [`account.updateBusinessLocation`](../../method/account.updateBusinessLocation/README.md) , [`account.updateBusinessWorkHours`](../../method/account.updateBusinessWorkHours/README.md) , [`account.toggleSponsoredMessages`](../../method/account.toggleSponsoredMessages/README.md) , [`account.createBusinessChatLink`](../../method/account.createBusinessChatLink/README.md) , [`account.deleteBusinessChatLink`](../../method/account.deleteBusinessChatLink/README.md) , [`account.editBusinessChatLink`](../../method/account.editBusinessChatLink/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
