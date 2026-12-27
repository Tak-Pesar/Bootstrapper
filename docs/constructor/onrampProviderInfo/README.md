[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / onrampProviderInfo

# onrampProviderInfo

```tl
onrampProviderInfo#dc27582 flags:# supports_base_currencies:flags.0?true supports_limits:flags.1?true supports_quote:flags.2?true id:string name:string crypto_currencies:Vector<string> = OnrampProviderInfo;
```

* ID : `#0dc27582`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/onrampProviderInfo/](https://tl.liveproto.dev/constructor/onrampProviderInfo/)
* Telegram docs : [core.telegram.org/constructor/onrampProviderInfo](https://core.telegram.org/constructor/onrampProviderInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `supports_base_currencies` | `true` | Flag `flags.0` |  |
| `supports_limits` | `true` | Flag `flags.1` |  |
| `supports_quote` | `true` | Flag `flags.2` |  |
| `id` | `string` | Required |  |
| `name` | `string` | Required |  |
| `crypto_currencies` | `Vector<string>` | Required |  |

## Type

[`OnrampProviderInfo`](../../type/OnrampProviderInfo/README.md)

## Related

[`botInfo`](../../constructor/botInfo/README.md) , [`onrampAvailability`](../../constructor/onrampAvailability/README.md) , [`onrampLimits`](../../constructor/onrampLimits/README.md) , [`onrampQuote`](../../constructor/onrampQuote/README.md) , [`onrampSession`](../../constructor/onrampSession/README.md) , [`onrampMethodAvailability`](../../constructor/onrampMethodAvailability/README.md) , [`paymentRequestedInfo`](../../constructor/paymentRequestedInfo/README.md) , [`updateEmojiGameInfo`](../../constructor/updateEmojiGameInfo/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
