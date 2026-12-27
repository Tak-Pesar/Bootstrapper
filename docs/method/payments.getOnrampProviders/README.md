[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getOnrampProviders

# payments.getOnrampProviders

```tl
payments.getOnrampProviders#3f3e00dc flags:# crypto_currency:flags.0?string = Vector<OnrampProviderInfo>;
```

* ID : `#3f3e00dc`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getOnrampProviders/](https://tl.liveproto.dev/method/payments.getOnrampProviders/)
* Telegram docs : [core.telegram.org/method/payments.getOnrampProviders](https://core.telegram.org/method/payments.getOnrampProviders)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `crypto_currency` | `string` | Optional `flags.0` |  |

## Result

`Vector<`[`OnrampProviderInfo`](../../type/OnrampProviderInfo/README.md)`>`

Constructors that can be returned : [`onrampProviderInfo`](../../constructor/onrampProviderInfo/README.md)

## Related

[`payments.getOnrampAvailability`](../../method/payments.getOnrampAvailability/README.md) , [`payments.getOnrampLimits`](../../method/payments.getOnrampLimits/README.md) , [`payments.getOnrampQuote`](../../method/payments.getOnrampQuote/README.md) , [`payments.getOnrampBaseCurrencies`](../../method/payments.getOnrampBaseCurrencies/README.md) , [`payments.createOnrampSession`](../../method/payments.createOnrampSession/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
