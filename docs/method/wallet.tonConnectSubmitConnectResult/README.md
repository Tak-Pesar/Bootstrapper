[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / tonConnectSubmitConnectResult

# wallet.tonConnectSubmitConnectResult

```tl
wallet.tonConnectSubmitConnectResult#c2c00779 flags:# error:flags.0?true session_id:long challenge_answer:bytes body:bytes trace_id:flags.1?string = Bool;
```

* ID : `#c2c00779`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.tonConnectSubmitConnectResult/](https://tl.liveproto.dev/method/wallet.tonConnectSubmitConnectResult/)
* Telegram docs : [core.telegram.org/method/wallet.tonConnectSubmitConnectResult](https://core.telegram.org/method/wallet.tonConnectSubmitConnectResult)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `error` | `true` | Flag `flags.0` |  |
| `session_id` | `long` | Required |  |
| `challenge_answer` | `bytes` | Required |  |
| `body` | `bytes` | Required |  |
| `trace_id` | `string` | Optional `flags.1` |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`wallet.tonConnectSubmitResponse`](../../method/wallet.tonConnectSubmitResponse/README.md) , [`wallet.tonConnectClaimRequest`](../../method/wallet.tonConnectClaimRequest/README.md) , [`wallet.tonConnectCloseSession`](../../method/wallet.tonConnectCloseSession/README.md) , [`wallet.tonConnectCreateSession`](../../method/wallet.tonConnectCreateSession/README.md) , [`wallet.tonConnectGetPending`](../../method/wallet.tonConnectGetPending/README.md) , [`wallet.tonConnectGetSessions`](../../method/wallet.tonConnectGetSessions/README.md) , [`wallet.tonConnectRegisterKey`](../../method/wallet.tonConnectRegisterKey/README.md) , [`wallet.tonConnectNextEventId`](../../method/wallet.tonConnectNextEventId/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
