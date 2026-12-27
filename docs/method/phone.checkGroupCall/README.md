[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / checkGroupCall

# phone.checkGroupCall

Check which of the specified source IDs the server still recognizes as joined to a group call. This method can be used with all group call types, see here for more info

```tl
phone.checkGroupCall#b59cf977 call:InputGroupCall sources:Vector<int> = Vector<int>;
```

* ID : `#b59cf977`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.checkGroupCall/](https://tl.liveproto.dev/method/phone.checkGroupCall/)
* Telegram docs : [core.telegram.org/method/phone.checkGroupCall](https://core.telegram.org/method/phone.checkGroupCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Group call whose WebRTC connections should be checked |
| `sources` | `Vector<int>` | Required | Non-zero SSRC/source IDs of the caller's main and presentation connections |

## Result

`Vector<int>`

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |
| 400 | `GROUPCALL_JOIN_MISSING` | You haven't joined this group call |

## Related

[`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md) , [`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md) , [`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md) , [`phone.editGroupCallTitle`](../../method/phone.editGroupCallTitle/README.md)

## Layer history

* [Layer 129](../../layer/129/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Added
