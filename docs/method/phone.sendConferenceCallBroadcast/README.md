[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / sendConferenceCallBroadcast

# phone.sendConferenceCallBroadcast

Submit a verification message to conference call subchain 1, see subchains

```tl
phone.sendConferenceCallBroadcast#c6701900 call:InputGroupCall block:bytes = Updates;
```

* ID : `#c6701900`
* Schema : API , Layer 233
* Added : [Layer 202](../../layer/202/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.sendConferenceCallBroadcast/](https://tl.liveproto.dev/method/phone.sendConferenceCallBroadcast/)
* Telegram docs : [core.telegram.org/method/phone.sendConferenceCallBroadcast](https://core.telegram.org/method/phone.sendConferenceCallBroadcast)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Conference whose verification subchain should receive the message |
| `block` | `bytes` | Required | Serialized e2e.chain.GroupBroadcast verification message |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.createConferenceCall`](../../method/phone.createConferenceCall/README.md) , [`phone.declineConferenceCallInvite`](../../method/phone.declineConferenceCallInvite/README.md) , [`phone.deleteConferenceCallParticipants`](../../method/phone.deleteConferenceCallParticipants/README.md) , [`phone.inviteConferenceCallParticipant`](../../method/phone.inviteConferenceCallParticipant/README.md) , [`phone.sendGroupCallMessage`](../../method/phone.sendGroupCallMessage/README.md) , [`phone.sendGroupCallEncryptedMessage`](../../method/phone.sendGroupCallEncryptedMessage/README.md) , [`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Added
