[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / acceptCall

# phone.acceptCall

Accept incoming call, see here for more info on the full flow

```tl
phone.acceptCall#3bd2b4a0 peer:InputPhoneCall g_b:bytes protocol:PhoneCallProtocol = phone.PhoneCall;
```

* ID : `#3bd2b4a0`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.acceptCall/](https://tl.liveproto.dev/method/phone.acceptCall/)
* Telegram docs : [core.telegram.org/method/phone.acceptCall](https://core.telegram.org/method/phone.acceptCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPhoneCall`](../../type/InputPhoneCall/README.md) | Required | The call to accept |
| `g_b` | `bytes` | Required | Parameter for E2E encryption key exchange |
| `protocol` | [`PhoneCallProtocol`](../../type/PhoneCallProtocol/README.md) | Required | Phone call settings |

## Result

[`phone.PhoneCall`](../../type/phone.PhoneCall/README.md)

Constructors that can be returned : [`phone.phoneCall`](../../constructor/phone.phoneCall/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CALL_ALREADY_ACCEPTED` | The call was already accepted |
| 400 | `CALL_ALREADY_DECLINED` | The call was already declined |
| 500 | `CALL_OCCUPY_FAILED` | The call failed because the user is already making another call |
| 400 | `CALL_PEER_INVALID` | The provided call peer object is invalid |
| 406 | `CALL_PROTOCOL_COMPAT_LAYER_INVALID` | The other side of the call does not support any of the VoIP protocols supported by the local client, as specified by the protocol.layer and protocol.library\_versions fields |
| 400 | `CALL_PROTOCOL_FLAGS_INVALID` | Call protocol flags invalid |
| 400 | `CALL_PROTOCOL_LAYER_INVALID` | The specified protocol layer version range is invalid |

## Related

[`phone.confirmCall`](../../method/phone.confirmCall/README.md) , [`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.receivedCall`](../../method/phone.receivedCall/README.md) , [`phone.requestCall`](../../method/phone.requestCall/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createConferenceCall`](../../method/phone.createConferenceCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Added
