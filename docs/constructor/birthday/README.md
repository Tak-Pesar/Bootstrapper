[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / birthday

# birthday

Birthday information for a user

```tl
birthday#6c8e1e06 flags:# day:int month:int year:flags.0?int = Birthday;
```

* ID : `#6c8e1e06`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/birthday/](https://tl.liveproto.dev/constructor/birthday/)
* Telegram docs : [core.telegram.org/constructor/birthday](https://core.telegram.org/constructor/birthday)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `day` | `int` | Required | Birth day |
| `month` | `int` | Required | Birth month |
| `year` | `int` | Optional `flags.0` | (Optional) birth year |

## Type

[`Birthday`](../../type/Birthday/README.md)

## Related

[`contactBirthday`](../../constructor/contactBirthday/README.md) , [`privacyKeyBirthday`](../../constructor/privacyKeyBirthday/README.md) , [`inputPrivacyKeyBirthday`](../../constructor/inputPrivacyKeyBirthday/README.md) , [`messageActionSuggestBirthday`](../../constructor/messageActionSuggestBirthday/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
