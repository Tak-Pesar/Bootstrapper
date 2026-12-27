[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / finishTakeoutSession

# account.finishTakeoutSession

Terminate a takeout session, see here for more info

```tl
account.finishTakeoutSession#1d2652ee flags:# success:flags.0?true = Bool;
```

* ID : `#1d2652ee`
* Schema : API , Layer 233
* Added : [Layer 81](../../layer/81/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.finishTakeoutSession/](https://tl.liveproto.dev/method/account.finishTakeoutSession/)
* Telegram docs : [core.telegram.org/method/account.finishTakeoutSession](https://core.telegram.org/method/account.finishTakeoutSession)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `success` | `true` | Flag `flags.0` | Data exported successfully |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `TAKEOUT_REQUIRED` | A takeout session needs to be initialized first, see here for more info |

## Related

[`account.initTakeoutSession`](../../method/account.initTakeoutSession/README.md)

## Layer history

* [Layer 81](../../layer/81/README.md) : Added
