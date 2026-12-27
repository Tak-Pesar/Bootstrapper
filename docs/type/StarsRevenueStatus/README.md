[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarsRevenueStatus

# StarsRevenueStatus

Describes Telegram Star revenue balances

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarsRevenueStatus/](https://tl.liveproto.dev/type/StarsRevenueStatus/)
* Telegram docs : [core.telegram.org/type/StarsRevenueStatus](https://core.telegram.org/type/StarsRevenueStatus)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starsRevenueStatus`](../../constructor/starsRevenueStatus/README.md) | `#febe5491` | Describes Telegram Star revenue balances |

## Signature

```tl
starsRevenueStatus#febe5491 flags:# withdrawal_enabled:flags.0?true current_balance:StarsAmount available_balance:StarsAmount overall_revenue:StarsAmount next_withdrawal_at:flags.1?int = StarsRevenueStatus;
```

## Used by

### Contained in 2

[`payments.starsRevenueStats`](../../constructor/payments.starsRevenueStats/README.md) , [`updateStarsRevenueStatus`](../../constructor/updateStarsRevenueStatus/README.md)

## Layer history

* [Layer 182](../../layer/182/README.md) : Added
