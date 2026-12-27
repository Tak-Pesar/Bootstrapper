[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / saveDefaultSendAs

# phone.saveDefaultSendAs

Save the default peer displayed as the author of live story comments and reactions, see in-call messages

```tl
phone.saveDefaultSendAs#4167add1 call:InputGroupCall send_as:InputPeer = Bool;
```

* ID : `#4167add1`
* Schema : API , Layer 233
* Added : [Layer 217](../../layer/217/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.saveDefaultSendAs/](https://tl.liveproto.dev/method/phone.saveDefaultSendAs/)
* Telegram docs : [core.telegram.org/method/phone.saveDefaultSendAs](https://core.telegram.org/method/phone.saveDefaultSendAs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Live story group call |
| `send_as` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer to display as the author of subsequent comments and reactions |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.saveDefaultGroupCallJoinAs`](../../method/phone.saveDefaultGroupCallJoinAs/README.md) , [`phone.getGroupCallJoinAs`](../../method/phone.getGroupCallJoinAs/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Added
