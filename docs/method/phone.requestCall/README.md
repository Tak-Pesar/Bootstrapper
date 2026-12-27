[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / requestCall

# phone.requestCall

Start a telegram phone call, see here for more info on the full flow

```tl
phone.requestCall#42ff96ed flags:# video:flags.0?true user_id:InputUser random_id:int g_a_hash:bytes protocol:PhoneCallProtocol = phone.PhoneCall;
```

* ID : `#42ff96ed`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.requestCall/](https://tl.liveproto.dev/method/phone.requestCall/)
* Telegram docs : [core.telegram.org/method/phone.requestCall](https://core.telegram.org/method/phone.requestCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `video` | `true` | Flag `flags.0` | Whether to start a video call |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | Destination of the phone call |
| `random_id` | `int` | Required | Random ID to avoid resending the same object. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `g_a_hash` | `bytes` | Required | Parameter for E2E encryption key exchange |
| `protocol` | [`PhoneCallProtocol`](../../type/PhoneCallProtocol/README.md) | Required | Phone call settings |

## Result

[`phone.PhoneCall`](../../type/phone.PhoneCall/README.md)

Constructors that can be returned : [`phone.phoneCall`](../../constructor/phone.phoneCall/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CALL_PROTOCOL_FLAGS_INVALID` | Call protocol flags invalid |
| 400 | `CALL_PROTOCOL_LAYER_INVALID` | The specified protocol layer version range is invalid |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `PARTICIPANT_VERSION_OUTDATED` | The other participant does not use an up to date telegram client with support for calls |
| 500 | `RANDOM_ID_DUPLICATE` | You provided a random ID that was already used |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |
| 403 | `USER_IS_BLOCKED` | You were blocked by this user |
| 403 | `USER_PRIVACY_RESTRICTED` | The user's privacy settings do not allow you to do this |

## Related

[`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md) , [`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.receivedCall`](../../method/phone.receivedCall/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createConferenceCall`](../../method/phone.createConferenceCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Added
