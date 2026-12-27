[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateBusinessWorkHours

# account.updateBusinessWorkHours

```tl
account.updateBusinessWorkHours#4b00e066 flags:# business_work_hours:flags.0?BusinessWorkHours = Bool;
```

* ID : `#4b00e066`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateBusinessWorkHours/](https://tl.liveproto.dev/method/account.updateBusinessWorkHours/)
* Telegram docs : [core.telegram.org/method/account.updateBusinessWorkHours](https://core.telegram.org/method/account.updateBusinessWorkHours)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `business_work_hours` | [`BusinessWorkHours`](../../type/BusinessWorkHours/README.md) | Optional `flags.0` | Opening hours (optional, if not set removes all opening hours) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BUSINESS_WORK_HOURS_EMPTY` | No work hours were specified |
| 400 | `BUSINESS_WORK_HOURS_PERIOD_INVALID` | The specified work hours are invalid, see here for the exact requirements |
| 400 | `TIMEZONE_INVALID` | The specified timezone does not exist |

## Related

[`account.updateBusinessIntro`](../../method/account.updateBusinessIntro/README.md) , [`account.updateBusinessLocation`](../../method/account.updateBusinessLocation/README.md) , [`account.updateBusinessAwayMessage`](../../method/account.updateBusinessAwayMessage/README.md) , [`account.updateBusinessGreetingMessage`](../../method/account.updateBusinessGreetingMessage/README.md) , [`account.createBusinessChatLink`](../../method/account.createBusinessChatLink/README.md) , [`account.deleteBusinessChatLink`](../../method/account.deleteBusinessChatLink/README.md) , [`account.editBusinessChatLink`](../../method/account.editBusinessChatLink/README.md) , [`account.getBotBusinessConnection`](../../method/account.getBotBusinessConnection/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
