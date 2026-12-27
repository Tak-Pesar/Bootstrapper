[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / startScheduledGroupCall

# phone.startScheduledGroupCall

Start a scheduled group call

```tl
phone.startScheduledGroupCall#5680e342 call:InputGroupCall = Updates;
```

* ID : `#5680e342`
* Schema : API , Layer 233
* Added : [Layer 127](../../layer/127/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.startScheduledGroupCall/](https://tl.liveproto.dev/method/phone.startScheduledGroupCall/)
* Telegram docs : [core.telegram.org/method/phone.startScheduledGroupCall](https://core.telegram.org/method/phone.startScheduledGroupCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Scheduled video chat/livestream to start, before or after its scheduled date |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `GROUPCALL_ALREADY_STARTED` | The groupcall has already started, you can join directly using [phone.joinGroupCall](../../method/phone.joinGroupCall/README.md) |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.toggleGroupCallStartSubscription`](../../method/phone.toggleGroupCallStartSubscription/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md) , [`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md)

## Layer history

* [Layer 127](../../layer/127/README.md) : Added
