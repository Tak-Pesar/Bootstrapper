[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / OnrampLimits

# OnrampLimits

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/OnrampLimits/](https://tl.liveproto.dev/type/OnrampLimits/)
* Telegram docs : [core.telegram.org/type/OnrampLimits](https://core.telegram.org/type/OnrampLimits)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`onrampLimits`](../../constructor/onrampLimits/README.md) | `#7be2677e` |  |

## Signature

```tl
onrampLimits#7be2677e base_currency:string base_min_amount:string base_max_amount:string crypto_min_amount:string crypto_max_amount:string payment_method:string = OnrampLimits;
```

## Used by

### Returned by 1

[`payments.getOnrampLimits`](../../method/payments.getOnrampLimits/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
