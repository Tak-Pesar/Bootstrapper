[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / deleteGroupCallParticipantMessages

# phone.deleteGroupCallParticipantMessages

As an admin, delete all messages from a specific participant in the in-call message overlay of a video chat/livestream or live story, including in RTMP mode

```tl
phone.deleteGroupCallParticipantMessages#1dbfeca0 flags:# report_spam:flags.0?true call:InputGroupCall participant:InputPeer = Updates;
```

* ID : `#1dbfeca0`
* Schema : API , Layer 233
* Added : [Layer 217](../../layer/217/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.deleteGroupCallParticipantMessages/](https://tl.liveproto.dev/method/phone.deleteGroupCallParticipantMessages/)
* Telegram docs : [core.telegram.org/method/phone.deleteGroupCallParticipantMessages](https://core.telegram.org/method/phone.deleteGroupCallParticipantMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `report_spam` | `true` | Flag `flags.0` | Also report the participant's messages as spam |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Video chat/livestream or live story containing the messages |
| `participant` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The participant whose messages should be deleted |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md) , [`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md) , [`phone.sendGroupCallMessage`](../../method/phone.sendGroupCallMessage/README.md) , [`phone.sendGroupCallEncryptedMessage`](../../method/phone.sendGroupCallEncryptedMessage/README.md) , [`phone.deleteConferenceCallParticipants`](../../method/phone.deleteConferenceCallParticipants/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Added
