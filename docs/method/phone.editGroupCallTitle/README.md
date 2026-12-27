[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / editGroupCallTitle

# phone.editGroupCallTitle

Edit the title of a video chat or livestream. This method cannot be used with live stories or conferences, see here for more info

```tl
phone.editGroupCallTitle#1ca6ac0a call:InputGroupCall title:string = Updates;
```

* ID : `#1ca6ac0a`
* Schema : API , Layer 233
* Added : [Layer 125](../../layer/125/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.editGroupCallTitle/](https://tl.liveproto.dev/method/phone.editGroupCallTitle/)
* Telegram docs : [core.telegram.org/method/phone.editGroupCallTitle](https://core.telegram.org/method/phone.editGroupCallTitle)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Video chat or livestream whose title should be changed |
| `title` | `string` | Required | New title |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `GROUPCALL_FORBIDDEN` | The specified group call cannot be used in this context |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md) , [`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md)

## Layer history

* [Layer 125](../../layer/125/README.md) : Added
