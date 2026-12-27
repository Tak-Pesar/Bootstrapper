[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / OnrampProviderInfo

# OnrampProviderInfo

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/OnrampProviderInfo/](https://tl.liveproto.dev/type/OnrampProviderInfo/)
* Telegram docs : [core.telegram.org/type/OnrampProviderInfo](https://core.telegram.org/type/OnrampProviderInfo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`onrampProviderInfo`](../../constructor/onrampProviderInfo/README.md) | `#0dc27582` |  |

## Signature

```tl
onrampProviderInfo#dc27582 flags:# supports_base_currencies:flags.0?true supports_limits:flags.1?true supports_quote:flags.2?true id:string name:string crypto_currencies:Vector<string> = OnrampProviderInfo;
```

## Used by

### Returned by 1

[`payments.getOnrampProviders`](../../method/payments.getOnrampProviders/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
