[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / StarsStatus

# payments.StarsStatus

Info about the current Telegram Star subscriptions, balance and transaction history

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.StarsStatus/](https://tl.liveproto.dev/type/payments.StarsStatus/)
* Telegram docs : [core.telegram.org/type/payments.StarsStatus](https://core.telegram.org/type/payments.StarsStatus)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md) | `#6c9ce8ed` | Info about the current Telegram Star subscriptions, balance and transaction history |

## Signature

```tl
payments.starsStatus#6c9ce8ed flags:# balance:StarsAmount subscriptions:flags.1?Vector<StarsSubscription> subscriptions_next_offset:flags.2?string subscriptions_missing_balance:flags.4?long history:flags.3?Vector<StarsTransaction> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = payments.StarsStatus;
```

## Used by

### Returned by 4

[`payments.getStarsStatus`](../../method/payments.getStarsStatus/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md) , [`payments.getStarsTransactions`](../../method/payments.getStarsTransactions/README.md) , [`payments.getStarsTransactionsByID`](../../method/payments.getStarsTransactionsByID/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Added
