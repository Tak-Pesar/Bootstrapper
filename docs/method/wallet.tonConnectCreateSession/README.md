[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / tonConnectCreateSession

# wallet.tonConnectCreateSession

```tl
wallet.tonConnectCreateSession#cc931046 dapp_client_id:string manifest_url:string = TonConnectSession;
```

* ID : `#cc931046`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.tonConnectCreateSession/](https://tl.liveproto.dev/method/wallet.tonConnectCreateSession/)
* Telegram docs : [core.telegram.org/method/wallet.tonConnectCreateSession](https://core.telegram.org/method/wallet.tonConnectCreateSession)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `dapp_client_id` | `string` | Required |  |
| `manifest_url` | `string` | Required |  |

## Result

[`TonConnectSession`](../../type/TonConnectSession/README.md)

Constructors that can be returned : [`tonConnectSession`](../../constructor/tonConnectSession/README.md)

## Related

[`wallet.tonConnectCloseSession`](../../method/wallet.tonConnectCloseSession/README.md) , [`wallet.tonConnectGetSessions`](../../method/wallet.tonConnectGetSessions/README.md) , [`wallet.tonConnectClaimRequest`](../../method/wallet.tonConnectClaimRequest/README.md) , [`wallet.tonConnectGetPending`](../../method/wallet.tonConnectGetPending/README.md) , [`wallet.tonConnectRegisterKey`](../../method/wallet.tonConnectRegisterKey/README.md) , [`wallet.tonConnectSubmitResponse`](../../method/wallet.tonConnectSubmitResponse/README.md) , [`wallet.tonConnectNextEventId`](../../method/wallet.tonConnectNextEventId/README.md) , [`wallet.tonConnectSubmitConnectResult`](../../method/wallet.tonConnectSubmitConnectResult/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
