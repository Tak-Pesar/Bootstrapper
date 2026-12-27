[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / confirmCall

# phone.confirmCall

Complete phone call E2E encryption key exchange , see here for more info on the full flow

```tl
phone.confirmCall#2efe1722 peer:InputPhoneCall g_a:bytes key_fingerprint:long protocol:PhoneCallProtocol = phone.PhoneCall;
```

* ID : `#2efe1722`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.confirmCall/](https://tl.liveproto.dev/method/phone.confirmCall/)
* Telegram docs : [core.telegram.org/method/phone.confirmCall](https://core.telegram.org/method/phone.confirmCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPhoneCall`](../../type/InputPhoneCall/README.md) | Required | The phone call |
| `g_a` | `bytes` | Required | Parameter for E2E encryption key exchange |
| `key_fingerprint` | `long` | Required | Key fingerprint |
| `protocol` | [`PhoneCallProtocol`](../../type/PhoneCallProtocol/README.md) | Required | Phone call settings |

## Result

[`phone.PhoneCall`](../../type/phone.PhoneCall/README.md)

Constructors that can be returned : [`phone.phoneCall`](../../constructor/phone.phoneCall/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CALL_ALREADY_DECLINED` | The call was already declined |
| 400 | `CALL_PEER_INVALID` | The provided call peer object is invalid |

## Related

[`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.receivedCall`](../../method/phone.receivedCall/README.md) , [`phone.requestCall`](../../method/phone.requestCall/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createConferenceCall`](../../method/phone.createConferenceCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
