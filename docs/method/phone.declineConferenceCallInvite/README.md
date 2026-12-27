[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / declineConferenceCallInvite

# phone.declineConferenceCallInvite

Decline a conference call invite

```tl
phone.declineConferenceCallInvite#3c479971 msg_id:int = Updates;
```

* ID : `#3c479971`
* Schema : API , Layer 233
* Added : [Layer 202](../../layer/202/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.declineConferenceCallInvite/](https://tl.liveproto.dev/method/phone.declineConferenceCallInvite/)
* Telegram docs : [core.telegram.org/method/phone.declineConferenceCallInvite](https://core.telegram.org/method/phone.declineConferenceCallInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `msg_id` | `int` | Required | The ID of the [messageActionConferenceCall](../../constructor/messageActionConferenceCall/README.md) to decline |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |

## Related

[`phone.inviteConferenceCallParticipant`](../../method/phone.inviteConferenceCallParticipant/README.md) , [`phone.createConferenceCall`](../../method/phone.createConferenceCall/README.md) , [`phone.deleteConferenceCallParticipants`](../../method/phone.deleteConferenceCallParticipants/README.md) , [`phone.exportGroupCallInvite`](../../method/phone.exportGroupCallInvite/README.md) , [`phone.inviteToGroupCall`](../../method/phone.inviteToGroupCall/README.md) , [`phone.sendConferenceCallBroadcast`](../../method/phone.sendConferenceCallBroadcast/README.md) , [`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Added
