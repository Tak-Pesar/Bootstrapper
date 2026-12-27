[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateBusinessIntro

# account.updateBusinessIntro

Set or remove the Telegram Business introduction

```tl
account.updateBusinessIntro#a614d034 flags:# intro:flags.0?InputBusinessIntro = Bool;
```

* ID : `#a614d034`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateBusinessIntro/](https://tl.liveproto.dev/method/account.updateBusinessIntro/)
* Telegram docs : [core.telegram.org/method/account.updateBusinessIntro](https://core.telegram.org/method/account.updateBusinessIntro)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `intro` | [`InputBusinessIntro`](../../type/InputBusinessIntro/README.md) | Optional `flags.0` | Telegram Business introduction, to remove it call the method without setting this flag |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.updateBusinessLocation`](../../method/account.updateBusinessLocation/README.md) , [`account.updateBusinessAwayMessage`](../../method/account.updateBusinessAwayMessage/README.md) , [`account.updateBusinessGreetingMessage`](../../method/account.updateBusinessGreetingMessage/README.md) , [`account.updateBusinessWorkHours`](../../method/account.updateBusinessWorkHours/README.md) , [`account.createBusinessChatLink`](../../method/account.createBusinessChatLink/README.md) , [`account.deleteBusinessChatLink`](../../method/account.deleteBusinessChatLink/README.md) , [`account.editBusinessChatLink`](../../method/account.editBusinessChatLink/README.md) , [`account.getBotBusinessConnection`](../../method/account.getBotBusinessConnection/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
