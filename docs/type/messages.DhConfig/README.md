[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / DhConfig

# messages.DhConfig

Contains Diffie-Hellman key generation protocol parameters

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.DhConfig/](https://tl.liveproto.dev/type/messages.DhConfig/)
* Telegram docs : [core.telegram.org/type/messages.DhConfig](https://core.telegram.org/type/messages.DhConfig)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.dhConfigNotModified`](../../constructor/messages.dhConfigNotModified/README.md) | `#c0e24635` | Configuring parameters did not change |
| [`messages.dhConfig`](../../constructor/messages.dhConfig/README.md) | `#2c221edd` | New set of configuring parameters |

## Signature

```tl
messages.dhConfigNotModified#c0e24635 random:bytes = messages.DhConfig;
messages.dhConfig#2c221edd g:int p:bytes version:int random:bytes = messages.DhConfig;
```

## Used by

### Returned by 1

[`messages.getDhConfig`](../../method/messages.getDhConfig/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
