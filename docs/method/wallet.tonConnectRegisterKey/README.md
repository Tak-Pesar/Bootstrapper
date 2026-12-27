[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / tonConnectRegisterKey

# wallet.tonConnectRegisterKey

```tl
wallet.tonConnectRegisterKey#338bcf1c session_id:long client_id:string = wallet.TonConnectChallenge;
```

* ID : `#338bcf1c`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.tonConnectRegisterKey/](https://tl.liveproto.dev/method/wallet.tonConnectRegisterKey/)
* Telegram docs : [core.telegram.org/method/wallet.tonConnectRegisterKey](https://core.telegram.org/method/wallet.tonConnectRegisterKey)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `session_id` | `long` | Required |  |
| `client_id` | `string` | Required |  |

## Result

[`wallet.TonConnectChallenge`](../../type/wallet.TonConnectChallenge/README.md)

Constructors that can be returned : [`wallet.tonConnectChallenge`](../../constructor/wallet.tonConnectChallenge/README.md)

## Related

[`wallet.tonConnectClaimRequest`](../../method/wallet.tonConnectClaimRequest/README.md) , [`wallet.tonConnectCloseSession`](../../method/wallet.tonConnectCloseSession/README.md) , [`wallet.tonConnectCreateSession`](../../method/wallet.tonConnectCreateSession/README.md) , [`wallet.tonConnectGetPending`](../../method/wallet.tonConnectGetPending/README.md) , [`wallet.tonConnectGetSessions`](../../method/wallet.tonConnectGetSessions/README.md) , [`wallet.tonConnectSubmitResponse`](../../method/wallet.tonConnectSubmitResponse/README.md) , [`wallet.tonConnectNextEventId`](../../method/wallet.tonConnectNextEventId/README.md) , [`wallet.tonConnectSubmitConnectResult`](../../method/wallet.tonConnectSubmitConnectResult/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
