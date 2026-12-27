[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / OnrampAvailability

# OnrampAvailability

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/OnrampAvailability/](https://tl.liveproto.dev/type/OnrampAvailability/)
* Telegram docs : [core.telegram.org/type/OnrampAvailability](https://core.telegram.org/type/OnrampAvailability)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`onrampAvailability`](../../constructor/onrampAvailability/README.md) | `#f9c84973` |  |

## Signature

```tl
onrampAvailability#f9c84973 flags:# allowed:flags.0?true buy_allowed:flags.1?true country_code:string state:flags.2?string methods:Vector<OnrampMethodAvailability> = OnrampAvailability;
```

## Used by

### Returned by 1

[`payments.getOnrampAvailability`](../../method/payments.getOnrampAvailability/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
