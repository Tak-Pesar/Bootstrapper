[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getOnrampAvailability

# payments.getOnrampAvailability

```tl
payments.getOnrampAvailability#2ec29951 flags:# provider:string crypto_currency:string base_currency:flags.0?string = OnrampAvailability;
```

* ID : `#2ec29951`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getOnrampAvailability/](https://tl.liveproto.dev/method/payments.getOnrampAvailability/)
* Telegram docs : [core.telegram.org/method/payments.getOnrampAvailability](https://core.telegram.org/method/payments.getOnrampAvailability)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `provider` | `string` | Required |  |
| `crypto_currency` | `string` | Required |  |
| `base_currency` | `string` | Optional `flags.0` |  |

## Result

[`OnrampAvailability`](../../type/OnrampAvailability/README.md)

Constructors that can be returned : [`onrampAvailability`](../../constructor/onrampAvailability/README.md)

## Related

[`payments.getOnrampLimits`](../../method/payments.getOnrampLimits/README.md) , [`payments.getOnrampProviders`](../../method/payments.getOnrampProviders/README.md) , [`payments.getOnrampQuote`](../../method/payments.getOnrampQuote/README.md) , [`payments.getOnrampBaseCurrencies`](../../method/payments.getOnrampBaseCurrencies/README.md) , [`payments.createOnrampSession`](../../method/payments.createOnrampSession/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
