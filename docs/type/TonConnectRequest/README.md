[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / TonConnectRequest

# TonConnectRequest

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/TonConnectRequest/](https://tl.liveproto.dev/type/TonConnectRequest/)
* Telegram docs : [core.telegram.org/type/TonConnectRequest](https://core.telegram.org/type/TonConnectRequest)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`tonConnectRequest`](../../constructor/tonConnectRequest/README.md) | `#a15f8513` |  |

## Signature

```tl
tonConnectRequest#a15f8513 flags:# session_id:long msg_id:int body:bytes expires:int topic:flags.0?string trace_id:flags.1?string = TonConnectRequest;
```

## Used by

### Contained in 1

[`wallet.tonConnectPending`](../../constructor/wallet.tonConnectPending/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
