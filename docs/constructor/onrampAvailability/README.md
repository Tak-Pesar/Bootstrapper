[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / onrampAvailability

# onrampAvailability

```tl
onrampAvailability#f9c84973 flags:# allowed:flags.0?true buy_allowed:flags.1?true country_code:string state:flags.2?string methods:Vector<OnrampMethodAvailability> = OnrampAvailability;
```

* ID : `#f9c84973`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/onrampAvailability/](https://tl.liveproto.dev/constructor/onrampAvailability/)
* Telegram docs : [core.telegram.org/constructor/onrampAvailability](https://core.telegram.org/constructor/onrampAvailability)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `allowed` | `true` | Flag `flags.0` |  |
| `buy_allowed` | `true` | Flag `flags.1` |  |
| `country_code` | `string` | Required |  |
| `state` | `string` | Optional `flags.2` |  |
| `methods` | `Vector<`[`OnrampMethodAvailability`](../../type/OnrampMethodAvailability/README.md)`>` | Required |  |

## Type

[`OnrampAvailability`](../../type/OnrampAvailability/README.md)

## Related

[`onrampMethodAvailability`](../../constructor/onrampMethodAvailability/README.md) , [`onrampLimits`](../../constructor/onrampLimits/README.md) , [`onrampQuote`](../../constructor/onrampQuote/README.md) , [`onrampSession`](../../constructor/onrampSession/README.md) , [`onrampProviderInfo`](../../constructor/onrampProviderInfo/README.md) , [`walletTransactionPeerOnramp`](../../constructor/walletTransactionPeerOnramp/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
