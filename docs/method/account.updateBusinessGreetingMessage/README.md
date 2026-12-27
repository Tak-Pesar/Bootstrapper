[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateBusinessGreetingMessage

# account.updateBusinessGreetingMessage

Set a list of Telegram Business greeting messages

```tl
account.updateBusinessGreetingMessage#66cdafc4 flags:# message:flags.0?InputBusinessGreetingMessage = Bool;
```

* ID : `#66cdafc4`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateBusinessGreetingMessage/](https://tl.liveproto.dev/method/account.updateBusinessGreetingMessage/)
* Telegram docs : [core.telegram.org/method/account.updateBusinessGreetingMessage](https://core.telegram.org/method/account.updateBusinessGreetingMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `message` | [`InputBusinessGreetingMessage`](../../type/InputBusinessGreetingMessage/README.md) | Optional `flags.0` | Greeting message configuration and contents |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.updateBusinessAwayMessage`](../../method/account.updateBusinessAwayMessage/README.md) , [`account.updateBusinessIntro`](../../method/account.updateBusinessIntro/README.md) , [`account.updateBusinessLocation`](../../method/account.updateBusinessLocation/README.md) , [`account.updateBusinessWorkHours`](../../method/account.updateBusinessWorkHours/README.md) , [`account.toggleSponsoredMessages`](../../method/account.toggleSponsoredMessages/README.md) , [`account.createBusinessChatLink`](../../method/account.createBusinessChatLink/README.md) , [`account.deleteBusinessChatLink`](../../method/account.deleteBusinessChatLink/README.md) , [`account.editBusinessChatLink`](../../method/account.editBusinessChatLink/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
