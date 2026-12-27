[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / discardCall

# phone.discardCall

Refuse or end running call, see here for more info on the full flow

```tl
phone.discardCall#b2cbc1c0 flags:# video:flags.0?true peer:InputPhoneCall duration:int reason:PhoneCallDiscardReason connection_id:long = Updates;
```

* ID : `#b2cbc1c0`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.discardCall/](https://tl.liveproto.dev/method/phone.discardCall/)
* Telegram docs : [core.telegram.org/method/phone.discardCall](https://core.telegram.org/method/phone.discardCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `video` | `true` | Flag `flags.0` | Whether this is a video call |
| `peer` | [`InputPhoneCall`](../../type/InputPhoneCall/README.md) | Required | The phone call |
| `duration` | `int` | Required | Call duration |
| `reason` | [`PhoneCallDiscardReason`](../../type/PhoneCallDiscardReason/README.md) | Required | Why was the call discarded |
| `connection_id` | `long` | Required | Preferred libtgvoip relay ID |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CALL_ALREADY_ACCEPTED` | The call was already accepted |
| 500 | `CALL_OCCUPY_FAILED` | The call failed because the user is already making another call |
| 400 | `CALL_PEER_INVALID` | The provided call peer object is invalid |

## Related

[`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md) , [`phone.receivedCall`](../../method/phone.receivedCall/README.md) , [`phone.requestCall`](../../method/phone.requestCall/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createConferenceCall`](../../method/phone.createConferenceCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md)

## Layer history

* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Added
