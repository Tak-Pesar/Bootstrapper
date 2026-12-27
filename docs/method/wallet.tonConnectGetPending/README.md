[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / tonConnectGetPending

# wallet.tonConnectGetPending

```tl
wallet.tonConnectGetPending#11aee065 flags:# dapp_client_id:flags.0?string session_id:flags.1?long = wallet.TonConnectPending;
```

* ID : `#11aee065`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.tonConnectGetPending/](https://tl.liveproto.dev/method/wallet.tonConnectGetPending/)
* Telegram docs : [core.telegram.org/method/wallet.tonConnectGetPending](https://core.telegram.org/method/wallet.tonConnectGetPending)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `dapp_client_id` | `string` | Optional `flags.0` |  |
| `session_id` | `long` | Optional `flags.1` |  |

## Result

[`wallet.TonConnectPending`](../../type/wallet.TonConnectPending/README.md)

Constructors that can be returned : [`wallet.tonConnectPending`](../../constructor/wallet.tonConnectPending/README.md)

## Related

[`wallet.tonConnectGetSessions`](../../method/wallet.tonConnectGetSessions/README.md) , [`wallet.tonConnectClaimRequest`](../../method/wallet.tonConnectClaimRequest/README.md) , [`wallet.tonConnectCloseSession`](../../method/wallet.tonConnectCloseSession/README.md) , [`wallet.tonConnectCreateSession`](../../method/wallet.tonConnectCreateSession/README.md) , [`wallet.tonConnectRegisterKey`](../../method/wallet.tonConnectRegisterKey/README.md) , [`wallet.tonConnectSubmitResponse`](../../method/wallet.tonConnectSubmitResponse/README.md) , [`wallet.tonConnectNextEventId`](../../method/wallet.tonConnectNextEventId/README.md) , [`wallet.tonConnectSubmitConnectResult`](../../method/wallet.tonConnectSubmitConnectResult/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
