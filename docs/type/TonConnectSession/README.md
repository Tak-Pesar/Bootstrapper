[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / TonConnectSession

# TonConnectSession

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/TonConnectSession/](https://tl.liveproto.dev/type/TonConnectSession/)
* Telegram docs : [core.telegram.org/type/TonConnectSession](https://core.telegram.org/type/TonConnectSession)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`tonConnectSession`](../../constructor/tonConnectSession/README.md) | `#126556c6` |  |

## Signature

```tl
tonConnectSession#126556c6 flags:# pending:flags.0?true closing:flags.1?true closed:flags.2?true id:long dapp_client_id:string client_id:flags.3?string nonce:bytes manifest:flags.4?TonConnectManifest manifest_error:flags.5?int date:int = TonConnectSession;
```

## Used by

### Returned by 1

[`wallet.tonConnectCreateSession`](../../method/wallet.tonConnectCreateSession/README.md)

### Contained in 3

[`updateWalletTonConnectSession`](../../constructor/updateWalletTonConnectSession/README.md) , [`wallet.tonConnectPending`](../../constructor/wallet.tonConnectPending/README.md) , [`wallet.tonConnectSessions`](../../constructor/wallet.tonConnectSessions/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
