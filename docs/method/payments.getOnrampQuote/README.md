[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getOnrampQuote

# payments.getOnrampQuote

```tl
payments.getOnrampQuote#e06645fa flags:# provider:string crypto_currency:string base_currency:string base_amount:flags.0?string crypto_amount:flags.1?string payment_method:flags.2?string = OnrampQuote;
```

* ID : `#e06645fa`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getOnrampQuote/](https://tl.liveproto.dev/method/payments.getOnrampQuote/)
* Telegram docs : [core.telegram.org/method/payments.getOnrampQuote](https://core.telegram.org/method/payments.getOnrampQuote)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `provider` | `string` | Required |  |
| `crypto_currency` | `string` | Required |  |
| `base_currency` | `string` | Required |  |
| `base_amount` | `string` | Optional `flags.0` |  |
| `crypto_amount` | `string` | Optional `flags.1` |  |
| `payment_method` | `string` | Optional `flags.2` |  |

## Result

[`OnrampQuote`](../../type/OnrampQuote/README.md)

Constructors that can be returned : [`onrampQuote`](../../constructor/onrampQuote/README.md)

## Related

[`payments.getOnrampAvailability`](../../method/payments.getOnrampAvailability/README.md) , [`payments.getOnrampLimits`](../../method/payments.getOnrampLimits/README.md) , [`payments.getOnrampProviders`](../../method/payments.getOnrampProviders/README.md) , [`payments.getOnrampBaseCurrencies`](../../method/payments.getOnrampBaseCurrencies/README.md) , [`payments.createOnrampSession`](../../method/payments.createOnrampSession/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
