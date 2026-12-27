[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / deleteGroupCallMessages

# phone.deleteGroupCallMessages

Delete specific messages from the in-call message overlay of a video chat/livestream or live story, including in RTMP mode

```tl
phone.deleteGroupCallMessages#f64f54f7 flags:# report_spam:flags.0?true call:InputGroupCall messages:Vector<int> = Updates;
```

* ID : `#f64f54f7`
* Schema : API , Layer 233
* Added : [Layer 217](../../layer/217/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.deleteGroupCallMessages/](https://tl.liveproto.dev/method/phone.deleteGroupCallMessages/)
* Telegram docs : [core.telegram.org/method/phone.deleteGroupCallMessages](https://core.telegram.org/method/phone.deleteGroupCallMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `report_spam` | `true` | Flag `flags.0` | When moderating another participant's messages, also report them as spam |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Video chat/livestream or live story containing the messages |
| `messages` | `Vector<int>` | Required | IDs of the messages to delete |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.deleteGroupCallParticipantMessages`](../../method/phone.deleteGroupCallParticipantMessages/README.md) , [`phone.sendGroupCallMessage`](../../method/phone.sendGroupCallMessage/README.md) , [`phone.sendGroupCallEncryptedMessage`](../../method/phone.sendGroupCallEncryptedMessage/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Added
