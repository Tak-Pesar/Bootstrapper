[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / tonConnectSession

# tonConnectSession

```tl
tonConnectSession#126556c6 flags:# pending:flags.0?true closing:flags.1?true closed:flags.2?true id:long dapp_client_id:string client_id:flags.3?string nonce:bytes manifest:flags.4?TonConnectManifest manifest_error:flags.5?int date:int = TonConnectSession;
```

* ID : `#126556c6`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/tonConnectSession/](https://tl.liveproto.dev/constructor/tonConnectSession/)
* Telegram docs : [core.telegram.org/constructor/tonConnectSession](https://core.telegram.org/constructor/tonConnectSession)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `pending` | `true` | Flag `flags.0` |  |
| `closing` | `true` | Flag `flags.1` |  |
| `closed` | `true` | Flag `flags.2` |  |
| `id` | `long` | Required |  |
| `dapp_client_id` | `string` | Required |  |
| `client_id` | `string` | Optional `flags.3` |  |
| `nonce` | `bytes` | Required |  |
| `manifest` | [`TonConnectManifest`](../../type/TonConnectManifest/README.md) | Optional `flags.4` |  |
| `manifest_error` | `int` | Optional `flags.5` |  |
| `date` | `int` | Required |  |

## Type

[`TonConnectSession`](../../type/TonConnectSession/README.md)

## Related

[`inputTonConnectOauthSession`](../../constructor/inputTonConnectOauthSession/README.md) , [`updateWalletTonConnectSession`](../../constructor/updateWalletTonConnectSession/README.md) , [`tonConnectManifest`](../../constructor/tonConnectManifest/README.md) , [`tonConnectRequest`](../../constructor/tonConnectRequest/README.md) , [`tonConnectNextEventId`](../../constructor/tonConnectNextEventId/README.md) , [`messageActionWalletTonConnectRequest`](../../constructor/messageActionWalletTonConnectRequest/README.md) , [`updateWalletTonConnectPendingDisconnect`](../../constructor/updateWalletTonConnectPendingDisconnect/README.md) , [`onrampSession`](../../constructor/onrampSession/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
