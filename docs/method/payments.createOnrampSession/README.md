[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / createOnrampSession

# payments.createOnrampSession

```tl
payments.createOnrampSession#a2197cf6 flags:# provider:string crypto_currency:string address:string payment_method:flags.0?string base_currency:flags.1?string base_amount:flags.2?string memo:flags.3?string theme:flags.4?string success_return_url:flags.5?string fail_return_url:flags.6?string crypto_amount:flags.7?string = OnrampSession;
```

* ID : `#a2197cf6`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.createOnrampSession/](https://tl.liveproto.dev/method/payments.createOnrampSession/)
* Telegram docs : [core.telegram.org/method/payments.createOnrampSession](https://core.telegram.org/method/payments.createOnrampSession)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `provider` | `string` | Required |  |
| `crypto_currency` | `string` | Required |  |
| `address` | `string` | Required |  |
| `payment_method` | `string` | Optional `flags.0` |  |
| `base_currency` | `string` | Optional `flags.1` |  |
| `base_amount` | `string` | Optional `flags.2` |  |
| `memo` | `string` | Optional `flags.3` |  |
| `theme` | `string` | Optional `flags.4` |  |
| `success_return_url` | `string` | Optional `flags.5` |  |
| `fail_return_url` | `string` | Optional `flags.6` |  |
| `crypto_amount` | `string` | Optional `flags.7` |  |

## Result

[`OnrampSession`](../../type/OnrampSession/README.md)

Constructors that can be returned : [`onrampSession`](../../constructor/onrampSession/README.md)

## Related

[`payments.getOnrampAvailability`](../../method/payments.getOnrampAvailability/README.md) , [`payments.getOnrampLimits`](../../method/payments.getOnrampLimits/README.md) , [`payments.getOnrampProviders`](../../method/payments.getOnrampProviders/README.md) , [`payments.getOnrampQuote`](../../method/payments.getOnrampQuote/README.md) , [`payments.getOnrampBaseCurrencies`](../../method/payments.getOnrampBaseCurrencies/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
