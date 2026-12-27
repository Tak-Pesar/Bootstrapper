[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / OnrampQuote

# OnrampQuote

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/OnrampQuote/](https://tl.liveproto.dev/type/OnrampQuote/)
* Telegram docs : [core.telegram.org/type/OnrampQuote](https://core.telegram.org/type/OnrampQuote)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`onrampQuote`](../../constructor/onrampQuote/README.md) | `#7a8011e9` |  |

## Signature

```tl
onrampQuote#7a8011e9 base_currency:string base_amount:string crypto_currency:string crypto_amount:string crypto_price:string fee_amount:string extra_fee_amount:string network_fee_amount:string total_amount:string payment_method:string expires_date:int = OnrampQuote;
```

## Used by

### Returned by 1

[`payments.getOnrampQuote`](../../method/payments.getOnrampQuote/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
