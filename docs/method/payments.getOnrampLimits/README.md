[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getOnrampLimits

# payments.getOnrampLimits

```tl
payments.getOnrampLimits#80e851fd flags:# provider:string crypto_currency:string base_currency:string payment_method:flags.0?string = OnrampLimits;
```

* ID : `#80e851fd`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getOnrampLimits/](https://tl.liveproto.dev/method/payments.getOnrampLimits/)
* Telegram docs : [core.telegram.org/method/payments.getOnrampLimits](https://core.telegram.org/method/payments.getOnrampLimits)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `provider` | `string` | Required |  |
| `crypto_currency` | `string` | Required |  |
| `base_currency` | `string` | Required |  |
| `payment_method` | `string` | Optional `flags.0` |  |

## Result

[`OnrampLimits`](../../type/OnrampLimits/README.md)

Constructors that can be returned : [`onrampLimits`](../../constructor/onrampLimits/README.md)

## Related

[`payments.getOnrampAvailability`](../../method/payments.getOnrampAvailability/README.md) , [`payments.getOnrampProviders`](../../method/payments.getOnrampProviders/README.md) , [`payments.getOnrampQuote`](../../method/payments.getOnrampQuote/README.md) , [`payments.getOnrampBaseCurrencies`](../../method/payments.getOnrampBaseCurrencies/README.md) , [`payments.createOnrampSession`](../../method/payments.createOnrampSession/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
