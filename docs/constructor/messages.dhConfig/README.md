[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / dhConfig

# messages.dhConfig

New set of configuring parameters

```tl
messages.dhConfig#2c221edd g:int p:bytes version:int random:bytes = messages.DhConfig;
```

* ID : `#2c221edd`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.dhConfig/](https://tl.liveproto.dev/constructor/messages.dhConfig/)
* Telegram docs : [core.telegram.org/constructor/messages.dhConfig](https://core.telegram.org/constructor/messages.dhConfig)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `g` | `int` | Required | New value primitive root, see Wikipedia |
| `p` | `bytes` | Required | New value prime, see Wikipedia |
| `version` | `int` | Required | Version of set of parameters |
| `random` | `bytes` | Required | Random sequence of bytes of assigned length |

## Type

[`messages.DhConfig`](../../type/messages.DhConfig/README.md)

Other constructors of this type : [`messages.dhConfigNotModified`](../../constructor/messages.dhConfigNotModified/README.md)

## Related

[`messages.dhConfigNotModified`](../../constructor/messages.dhConfigNotModified/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
