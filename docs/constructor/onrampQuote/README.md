[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / onrampQuote

# onrampQuote

```tl
onrampQuote#7a8011e9 base_currency:string base_amount:string crypto_currency:string crypto_amount:string crypto_price:string fee_amount:string extra_fee_amount:string network_fee_amount:string total_amount:string payment_method:string expires_date:int = OnrampQuote;
```

* ID : `#7a8011e9`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/onrampQuote/](https://tl.liveproto.dev/constructor/onrampQuote/)
* Telegram docs : [core.telegram.org/constructor/onrampQuote](https://core.telegram.org/constructor/onrampQuote)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `base_currency` | `string` | Required |  |
| `base_amount` | `string` | Required |  |
| `crypto_currency` | `string` | Required |  |
| `crypto_amount` | `string` | Required |  |
| `crypto_price` | `string` | Required |  |
| `fee_amount` | `string` | Required |  |
| `extra_fee_amount` | `string` | Required |  |
| `network_fee_amount` | `string` | Required |  |
| `total_amount` | `string` | Required |  |
| `payment_method` | `string` | Required |  |
| `expires_date` | `int` | Required |  |

## Type

[`OnrampQuote`](../../type/OnrampQuote/README.md)

## Related

[`onrampAvailability`](../../constructor/onrampAvailability/README.md) , [`onrampLimits`](../../constructor/onrampLimits/README.md) , [`onrampSession`](../../constructor/onrampSession/README.md) , [`onrampMethodAvailability`](../../constructor/onrampMethodAvailability/README.md) , [`onrampProviderInfo`](../../constructor/onrampProviderInfo/README.md) , [`walletTransactionPeerOnramp`](../../constructor/walletTransactionPeerOnramp/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
