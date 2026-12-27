[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / inviteConferenceCallParticipant

# phone.inviteConferenceCallParticipant

Invite a user to a conference call

```tl
phone.inviteConferenceCallParticipant#bcf22685 flags:# video:flags.0?true call:InputGroupCall user_id:InputUser = Updates;
```

* ID : `#bcf22685`
* Schema : API , Layer 233
* Added : [Layer 202](../../layer/202/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.inviteConferenceCallParticipant/](https://tl.liveproto.dev/method/phone.inviteConferenceCallParticipant/)
* Telegram docs : [core.telegram.org/method/phone.inviteConferenceCallParticipant](https://core.telegram.org/method/phone.inviteConferenceCallParticipant)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `video` | `true` | Flag `flags.0` | Whether this is a video conference invitation |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | The conference call |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user to invite |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.declineConferenceCallInvite`](../../method/phone.declineConferenceCallInvite/README.md) , [`phone.deleteConferenceCallParticipants`](../../method/phone.deleteConferenceCallParticipants/README.md) , [`phone.createConferenceCall`](../../method/phone.createConferenceCall/README.md) , [`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md) , [`phone.exportGroupCallInvite`](../../method/phone.exportGroupCallInvite/README.md) , [`phone.inviteToGroupCall`](../../method/phone.inviteToGroupCall/README.md) , [`phone.sendConferenceCallBroadcast`](../../method/phone.sendConferenceCallBroadcast/README.md) , [`phone.deleteGroupCallParticipantMessages`](../../method/phone.deleteGroupCallParticipantMessages/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Added
