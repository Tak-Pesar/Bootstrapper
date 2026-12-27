[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / tonConnectSubmitResponse

# wallet.tonConnectSubmitResponse

```tl
wallet.tonConnectSubmitResponse#fac67d3c flags:# session_id:long msg_id:int body:bytes trace_id:flags.0?string = Bool;
```

* ID : `#fac67d3c`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.tonConnectSubmitResponse/](https://tl.liveproto.dev/method/wallet.tonConnectSubmitResponse/)
* Telegram docs : [core.telegram.org/method/wallet.tonConnectSubmitResponse](https://core.telegram.org/method/wallet.tonConnectSubmitResponse)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `session_id` | `long` | Required |  |
| `msg_id` | `int` | Required |  |
| `body` | `bytes` | Required |  |
| `trace_id` | `string` | Optional `flags.0` |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`wallet.tonConnectSubmitConnectResult`](../../method/wallet.tonConnectSubmitConnectResult/README.md) , [`wallet.tonConnectClaimRequest`](../../method/wallet.tonConnectClaimRequest/README.md) , [`wallet.tonConnectCloseSession`](../../method/wallet.tonConnectCloseSession/README.md) , [`wallet.tonConnectCreateSession`](../../method/wallet.tonConnectCreateSession/README.md) , [`wallet.tonConnectGetPending`](../../method/wallet.tonConnectGetPending/README.md) , [`wallet.tonConnectGetSessions`](../../method/wallet.tonConnectGetSessions/README.md) , [`wallet.tonConnectRegisterKey`](../../method/wallet.tonConnectRegisterKey/README.md) , [`wallet.tonConnectNextEventId`](../../method/wallet.tonConnectNextEventId/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
