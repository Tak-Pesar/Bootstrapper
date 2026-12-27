[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / AccountDaysTTL

# AccountDaysTTL

Time-to-live of current account

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/AccountDaysTTL/](https://tl.liveproto.dev/type/AccountDaysTTL/)
* Telegram docs : [core.telegram.org/type/AccountDaysTTL](https://core.telegram.org/type/AccountDaysTTL)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`accountDaysTTL`](../../constructor/accountDaysTTL/README.md) | `#b8d0afdf` | Time to live in days of the current account |

## Signature

```tl
accountDaysTTL#b8d0afdf days:int = AccountDaysTTL;
```

## Used by

### Returned by 1

[`account.getAccountTTL`](../../method/account.getAccountTTL/README.md)

### Accepted by 1

[`account.setAccountTTL`](../../method/account.setAccountTTL/README.md)

## Layer history

* [Layer 19](../../layer/19/README.md) : Added
