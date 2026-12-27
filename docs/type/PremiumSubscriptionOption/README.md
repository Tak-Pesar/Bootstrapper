[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PremiumSubscriptionOption

# PremiumSubscriptionOption

Telegram Premium subscription option

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PremiumSubscriptionOption/](https://tl.liveproto.dev/type/PremiumSubscriptionOption/)
* Telegram docs : [core.telegram.org/type/PremiumSubscriptionOption](https://core.telegram.org/type/PremiumSubscriptionOption)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`premiumSubscriptionOption`](../../constructor/premiumSubscriptionOption/README.md) | `#5f2d1df2` | Describes a Telegram Premium subscription option |

## Signature

```tl
premiumSubscriptionOption#5f2d1df2 flags:# current:flags.1?true can_purchase_upgrade:flags.2?true transaction:flags.3?string months:int currency:string amount:long bot_url:string store_product:flags.0?string = PremiumSubscriptionOption;
```

## Used by

### Contained in 1

[`help.premiumPromo`](../../constructor/help.premiumPromo/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
