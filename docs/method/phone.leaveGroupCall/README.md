[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / leaveGroupCall

# phone.leaveGroupCall

Leave a group call without ending it for other participants. This method can be used with all group call types, see here for more info

```tl
phone.leaveGroupCall#500377f9 call:InputGroupCall source:int = Updates;
```

* ID : `#500377f9`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.leaveGroupCall/](https://tl.liveproto.dev/method/phone.leaveGroupCall/)
* Telegram docs : [core.telegram.org/method/phone.leaveGroupCall](https://core.telegram.org/method/phone.leaveGroupCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Group call to leave |
| `source` | `int` | Required | Source ID of the main group call stream |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.leaveGroupCallPresentation`](../../method/phone.leaveGroupCallPresentation/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md) , [`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md)

## Layer history

* [Layer 122](../../layer/122/README.md) : Added
