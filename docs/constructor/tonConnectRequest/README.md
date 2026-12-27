[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / tonConnectRequest

# tonConnectRequest

```tl
tonConnectRequest#a15f8513 flags:# session_id:long msg_id:int body:bytes expires:int topic:flags.0?string trace_id:flags.1?string = TonConnectRequest;
```

* ID : `#a15f8513`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/tonConnectRequest/](https://tl.liveproto.dev/constructor/tonConnectRequest/)
* Telegram docs : [core.telegram.org/constructor/tonConnectRequest](https://core.telegram.org/constructor/tonConnectRequest)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `session_id` | `long` | Required |  |
| `msg_id` | `int` | Required |  |
| `body` | `bytes` | Required |  |
| `expires` | `int` | Required |  |
| `topic` | `string` | Optional `flags.0` |  |
| `trace_id` | `string` | Optional `flags.1` |  |

## Type

[`TonConnectRequest`](../../type/TonConnectRequest/README.md)

## Related

[`messageActionWalletTonConnectRequest`](../../constructor/messageActionWalletTonConnectRequest/README.md) , [`tonConnectManifest`](../../constructor/tonConnectManifest/README.md) , [`tonConnectSession`](../../constructor/tonConnectSession/README.md) , [`inputTonConnectOauthSession`](../../constructor/inputTonConnectOauthSession/README.md) , [`tonConnectNextEventId`](../../constructor/tonConnectNextEventId/README.md) , [`updateWalletTonConnectSession`](../../constructor/updateWalletTonConnectSession/README.md) , [`updateWalletTonConnectPendingDisconnect`](../../constructor/updateWalletTonConnectPendingDisconnect/README.md) , [`starsTonAmount`](../../constructor/starsTonAmount/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
