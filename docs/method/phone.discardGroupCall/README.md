[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / discardGroupCall

# phone.discardGroupCall

Terminate a group call, ending the room for all participants. This method can be used with all group call types, see here for more info

```tl
phone.discardGroupCall#7a777135 call:InputGroupCall = Updates;
```

* ID : `#7a777135`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.discardGroupCall/](https://tl.liveproto.dev/method/phone.discardGroupCall/)
* Telegram docs : [core.telegram.org/method/phone.discardGroupCall](https://core.telegram.org/method/phone.discardGroupCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | The group call to terminate |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_ALREADY_DISCARDED` | The group call was already discarded |
| 403 | `GROUPCALL_FORBIDDEN` | The specified group call cannot be used in this context |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md) , [`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md) , [`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md)

## Layer history

* [Layer 122](../../layer/122/README.md) : Added
