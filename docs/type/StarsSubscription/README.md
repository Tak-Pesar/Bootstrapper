[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarsSubscription

# StarsSubscription

Represents a Telegram Star subscription

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarsSubscription/](https://tl.liveproto.dev/type/StarsSubscription/)
* Telegram docs : [core.telegram.org/type/StarsSubscription](https://core.telegram.org/type/StarsSubscription)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starsSubscription`](../../constructor/starsSubscription/README.md) | `#2e6eab1a` | Represents a Telegram Star subscription |

## Signature

```tl
starsSubscription#2e6eab1a flags:# canceled:flags.0?true can_refulfill:flags.1?true missing_balance:flags.2?true bot_canceled:flags.7?true id:string peer:Peer until_date:int pricing:StarsSubscriptionPricing chat_invite_hash:flags.3?string title:flags.4?string photo:flags.5?WebDocument invoice_slug:flags.6?string = StarsSubscription;
```

## Used by

### Contained in 1

[`payments.starsStatus`](../../constructor/payments.starsStatus/README.md)

## Layer history

* [Layer 186](../../layer/186/README.md) : Added
