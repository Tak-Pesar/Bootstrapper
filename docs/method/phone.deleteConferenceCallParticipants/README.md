[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / deleteConferenceCallParticipants

# phone.deleteConferenceCallParticipants

Remove participants from a conference call

```tl
phone.deleteConferenceCallParticipants#8ca60525 flags:# only_left:flags.0?true kick:flags.1?true call:InputGroupCall ids:Vector<long> block:bytes = Updates;
```

* ID : `#8ca60525`
* Schema : API , Layer 233
* Added : [Layer 202](../../layer/202/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.deleteConferenceCallParticipants/](https://tl.liveproto.dev/method/phone.deleteConferenceCallParticipants/)
* Telegram docs : [core.telegram.org/method/phone.deleteConferenceCallParticipants](https://core.telegram.org/method/phone.deleteConferenceCallParticipants)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `only_left` | `true` | Flag `flags.0` | Whether this is a removal of members that already left the conference call |
| `kick` | `true` | Flag `flags.1` | Whether this is a forced removal of active members in a conference call |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Conference from which to remove participants |
| `ids` | `Vector<long>` | Required | User IDs to remove from the conference and E2E blockchain |
| `block` | `bytes` | Required | Main-chain block removing the specified users and establishing a new shared key, see removing a participant |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.inviteConferenceCallParticipant`](../../method/phone.inviteConferenceCallParticipant/README.md) , [`phone.deleteGroupCallParticipantMessages`](../../method/phone.deleteGroupCallParticipantMessages/README.md) , [`phone.createConferenceCall`](../../method/phone.createConferenceCall/README.md) , [`phone.declineConferenceCallInvite`](../../method/phone.declineConferenceCallInvite/README.md) , [`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md) , [`phone.sendConferenceCallBroadcast`](../../method/phone.sendConferenceCallBroadcast/README.md) , [`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md) , [`phone.acceptCall`](../../method/phone.acceptCall/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Added
