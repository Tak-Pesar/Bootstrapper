[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getOnrampBaseCurrencies

# payments.getOnrampBaseCurrencies

```tl
payments.getOnrampBaseCurrencies#1c8bedf3 provider:string crypto_currency:string = Vector<string>;
```

* ID : `#1c8bedf3`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getOnrampBaseCurrencies/](https://tl.liveproto.dev/method/payments.getOnrampBaseCurrencies/)
* Telegram docs : [core.telegram.org/method/payments.getOnrampBaseCurrencies](https://core.telegram.org/method/payments.getOnrampBaseCurrencies)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `provider` | `string` | Required |  |
| `crypto_currency` | `string` | Required |  |

## Result

`Vector<string>`

## Related

[`payments.getOnrampAvailability`](../../method/payments.getOnrampAvailability/README.md) , [`payments.getOnrampLimits`](../../method/payments.getOnrampLimits/README.md) , [`payments.getOnrampProviders`](../../method/payments.getOnrampProviders/README.md) , [`payments.getOnrampQuote`](../../method/payments.getOnrampQuote/README.md) , [`payments.createOnrampSession`](../../method/payments.createOnrampSession/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
