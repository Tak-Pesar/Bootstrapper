[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / PaidMessagesRevenue

# account.PaidMessagesRevenue

Total number of non-refunded Telegram Stars a user has spent on sending us messages either directly or through a channel, see here for more info on paid messages

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.PaidMessagesRevenue/](https://tl.liveproto.dev/type/account.PaidMessagesRevenue/)
* Telegram docs : [core.telegram.org/type/account.PaidMessagesRevenue](https://core.telegram.org/type/account.PaidMessagesRevenue)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.paidMessagesRevenue`](../../constructor/account.paidMessagesRevenue/README.md) | `#1e109708` | Total number of non-refunded Telegram Stars a user has spent on sending us messages either directly or through a channel, see here for more info on p… |

## Signature

```tl
account.paidMessagesRevenue#1e109708 stars_amount:long = account.PaidMessagesRevenue;
```

## Used by

### Returned by 1

[`account.getPaidMessagesRevenue`](../../method/account.getPaidMessagesRevenue/README.md)

## Layer history

* [Layer 200](../../layer/200/README.md) : Added
