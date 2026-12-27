[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getDhConfig

# messages.getDhConfig

Returns configuration parameters for Diffie-Hellman key generation. Can also return a random sequence of bytes of required length

```tl
messages.getDhConfig#26cf8950 version:int random_length:int = messages.DhConfig;
```

* ID : `#26cf8950`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getDhConfig/](https://tl.liveproto.dev/method/messages.getDhConfig/)
* Telegram docs : [core.telegram.org/method/messages.getDhConfig](https://core.telegram.org/method/messages.getDhConfig)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `version` | `int` | Required | Value of the version parameter from [messages.dhConfig](../../constructor/messages.dhConfig/README.md), available at the client |
| `random_length` | `int` | Required | Length of the required random sequence |

## Result

[`messages.DhConfig`](../../type/messages.DhConfig/README.md)

Constructors that can be returned : [`messages.dhConfigNotModified`](../../constructor/messages.dhConfigNotModified/README.md) , [`messages.dhConfig`](../../constructor/messages.dhConfig/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `RANDOM_LENGTH_INVALID` | Random length invalid |

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
