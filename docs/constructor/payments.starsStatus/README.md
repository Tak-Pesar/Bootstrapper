[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / starsStatus

# payments.starsStatus

Info about the current Telegram Star subscriptions, balance and transaction history

```tl
payments.starsStatus#6c9ce8ed flags:# balance:StarsAmount subscriptions:flags.1?Vector<StarsSubscription> subscriptions_next_offset:flags.2?string subscriptions_missing_balance:flags.4?long history:flags.3?Vector<StarsTransaction> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = payments.StarsStatus;
```

* ID : `#6c9ce8ed`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.starsStatus/](https://tl.liveproto.dev/constructor/payments.starsStatus/)
* Telegram docs : [core.telegram.org/constructor/payments.starsStatus](https://core.telegram.org/constructor/payments.starsStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `balance` | [`StarsAmount`](../../type/StarsAmount/README.md) | Required | Current Telegram Star balance |
| `subscriptions` | `Vector<`[`StarsSubscription`](../../type/StarsSubscription/README.md)`>` | Optional `flags.1` | Info about current Telegram Star subscriptions, only returned when invoking [payments.getStarsTransactions](../../method/payments.getStarsTransactions/README.md) and [payments.getStarsSubscriptions](../../method/payments.getStarsSubscriptions/README.md) |
| `subscriptions_next_offset` | `string` | Optional `flags.2` | Offset for pagination of subscriptions: only usable and returned when invoking [payments.getStarsSubscriptions](../../method/payments.getStarsSubscriptions/README.md) |
| `subscriptions_missing_balance` | `long` | Optional `flags.4` | The number of Telegram Stars the user should buy to be able to extend expired subscriptions soon (i.e. the current balance is not enough to extend all expired subscriptions) |
| `history` | `Vector<`[`StarsTransaction`](../../type/StarsTransaction/README.md)`>` | Optional `flags.3` | List of Telegram Star transactions (partial if next\_offset is set) |
| `next_offset` | `string` | Optional `flags.0` | Offset to use to fetch more transactions from the transaction history using [payments.getStarsTransactions](../../method/payments.getStarsTransactions/README.md) |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in history |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in history |

## Type

[`payments.StarsStatus`](../../type/payments.StarsStatus/README.md)

## Related

[`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.starsRevenueStats`](../../constructor/payments.starsRevenueStats/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 181](../../layer/181/README.md) : Added
