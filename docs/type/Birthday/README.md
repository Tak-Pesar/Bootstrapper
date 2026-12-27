[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Birthday

# Birthday

Birthday information for a user

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Birthday/](https://tl.liveproto.dev/type/Birthday/)
* Telegram docs : [core.telegram.org/type/Birthday](https://core.telegram.org/type/Birthday)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`birthday`](../../constructor/birthday/README.md) | `#6c8e1e06` | Birthday information for a user |

## Signature

```tl
birthday#6c8e1e06 flags:# day:int month:int year:flags.0?int = Birthday;
```

## Used by

### Accepted by 2

[`account.updateBirthday`](../../method/account.updateBirthday/README.md) , [`users.suggestBirthday`](../../method/users.suggestBirthday/README.md)

### Contained in 3

[`contactBirthday`](../../constructor/contactBirthday/README.md) , [`messageActionSuggestBirthday`](../../constructor/messageActionSuggestBirthday/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
