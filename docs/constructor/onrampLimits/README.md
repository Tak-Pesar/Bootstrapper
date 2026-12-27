[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / onrampLimits

# onrampLimits

```tl
onrampLimits#7be2677e base_currency:string base_min_amount:string base_max_amount:string crypto_min_amount:string crypto_max_amount:string payment_method:string = OnrampLimits;
```

* ID : `#7be2677e`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/onrampLimits/](https://tl.liveproto.dev/constructor/onrampLimits/)
* Telegram docs : [core.telegram.org/constructor/onrampLimits](https://core.telegram.org/constructor/onrampLimits)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `base_currency` | `string` | Required |  |
| `base_min_amount` | `string` | Required |  |
| `base_max_amount` | `string` | Required |  |
| `crypto_min_amount` | `string` | Required |  |
| `crypto_max_amount` | `string` | Required |  |
| `payment_method` | `string` | Required |  |

## Type

[`OnrampLimits`](../../type/OnrampLimits/README.md)

## Related

[`onrampAvailability`](../../constructor/onrampAvailability/README.md) , [`onrampQuote`](../../constructor/onrampQuote/README.md) , [`onrampSession`](../../constructor/onrampSession/README.md) , [`onrampMethodAvailability`](../../constructor/onrampMethodAvailability/README.md) , [`onrampProviderInfo`](../../constructor/onrampProviderInfo/README.md) , [`walletTransactionPeerOnramp`](../../constructor/walletTransactionPeerOnramp/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
