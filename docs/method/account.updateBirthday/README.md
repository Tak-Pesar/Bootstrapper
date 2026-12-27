[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateBirthday

# account.updateBirthday

Update our birthday, see here for more info

```tl
account.updateBirthday#cc6e0c11 flags:# birthday:flags.0?Birthday = Bool;
```

* ID : `#cc6e0c11`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateBirthday/](https://tl.liveproto.dev/method/account.updateBirthday/)
* Telegram docs : [core.telegram.org/method/account.updateBirthday](https://core.telegram.org/method/account.updateBirthday)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `birthday` | [`Birthday`](../../type/Birthday/README.md) | Optional `flags.0` | Birthday |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BIRTHDAY_INVALID` | An invalid age was specified, must be between 0 and 150 years |

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
