[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / saveDefaultGroupCallJoinAs

# phone.saveDefaultGroupCallJoinAs

Set the default peer used to join a video chat/livestream associated with a specific dialog

```tl
phone.saveDefaultGroupCallJoinAs#575e1f8c peer:InputPeer join_as:InputPeer = Bool;
```

* ID : `#575e1f8c`
* Schema : API , Layer 233
* Added : [Layer 127](../../layer/127/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.saveDefaultGroupCallJoinAs/](https://tl.liveproto.dev/method/phone.saveDefaultGroupCallJoinAs/)
* Telegram docs : [core.telegram.org/method/phone.saveDefaultGroupCallJoinAs](https://core.telegram.org/method/phone.saveDefaultGroupCallJoinAs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Basic group, supergroup or channel whose video chat/livestream default should be changed |
| `join_as` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Eligible peer to use by default when joining the dialog's video chats/livestreams, selected from [phone.getGroupCallJoinAs](../../method/phone.getGroupCallJoinAs/README.md) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `JOIN_AS_PEER_INVALID` | The specified peer cannot be used to join a group call |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`phone.getGroupCallJoinAs`](../../method/phone.getGroupCallJoinAs/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.joinGroupCallPresentation`](../../method/phone.joinGroupCallPresentation/README.md) , [`phone.saveDefaultSendAs`](../../method/phone.saveDefaultSendAs/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md)

## Layer history

* [Layer 127](../../layer/127/README.md) : Added
