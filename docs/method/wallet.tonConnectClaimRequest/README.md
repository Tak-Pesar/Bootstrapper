[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / tonConnectClaimRequest

# wallet.tonConnectClaimRequest

```tl
wallet.tonConnectClaimRequest#66b57b41 flags:# declined:flags.1?true session_id:long msg_id:int app_request_id:string challenge_answer:flags.0?bytes = Bool;
```

* ID : `#66b57b41`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.tonConnectClaimRequest/](https://tl.liveproto.dev/method/wallet.tonConnectClaimRequest/)
* Telegram docs : [core.telegram.org/method/wallet.tonConnectClaimRequest](https://core.telegram.org/method/wallet.tonConnectClaimRequest)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `declined` | `true` | Flag `flags.1` |  |
| `session_id` | `long` | Required |  |
| `msg_id` | `int` | Required |  |
| `app_request_id` | `string` | Required |  |
| `challenge_answer` | `bytes` | Optional `flags.0` |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`wallet.tonConnectCloseSession`](../../method/wallet.tonConnectCloseSession/README.md) , [`wallet.tonConnectCreateSession`](../../method/wallet.tonConnectCreateSession/README.md) , [`wallet.tonConnectGetPending`](../../method/wallet.tonConnectGetPending/README.md) , [`wallet.tonConnectGetSessions`](../../method/wallet.tonConnectGetSessions/README.md) , [`wallet.tonConnectRegisterKey`](../../method/wallet.tonConnectRegisterKey/README.md) , [`wallet.tonConnectSubmitResponse`](../../method/wallet.tonConnectSubmitResponse/README.md) , [`wallet.tonConnectNextEventId`](../../method/wallet.tonConnectNextEventId/README.md) , [`wallet.tonConnectSubmitConnectResult`](../../method/wallet.tonConnectSubmitConnectResult/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
