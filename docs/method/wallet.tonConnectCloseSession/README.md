[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / tonConnectCloseSession

# wallet.tonConnectCloseSession

```tl
wallet.tonConnectCloseSession#d63f61ce flags:# session_id:long body:flags.0?bytes = Bool;
```

* ID : `#d63f61ce`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.tonConnectCloseSession/](https://tl.liveproto.dev/method/wallet.tonConnectCloseSession/)
* Telegram docs : [core.telegram.org/method/wallet.tonConnectCloseSession](https://core.telegram.org/method/wallet.tonConnectCloseSession)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `session_id` | `long` | Required |  |
| `body` | `bytes` | Optional `flags.0` |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`wallet.tonConnectCreateSession`](../../method/wallet.tonConnectCreateSession/README.md) , [`wallet.tonConnectGetSessions`](../../method/wallet.tonConnectGetSessions/README.md) , [`wallet.tonConnectClaimRequest`](../../method/wallet.tonConnectClaimRequest/README.md) , [`wallet.tonConnectGetPending`](../../method/wallet.tonConnectGetPending/README.md) , [`wallet.tonConnectRegisterKey`](../../method/wallet.tonConnectRegisterKey/README.md) , [`wallet.tonConnectSubmitResponse`](../../method/wallet.tonConnectSubmitResponse/README.md) , [`wallet.tonConnectNextEventId`](../../method/wallet.tonConnectNextEventId/README.md) , [`wallet.tonConnectSubmitConnectResult`](../../method/wallet.tonConnectSubmitConnectResult/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
