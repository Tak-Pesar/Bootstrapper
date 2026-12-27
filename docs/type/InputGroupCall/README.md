[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputGroupCall

# InputGroupCall

Indicates a group call

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputGroupCall/](https://tl.liveproto.dev/type/InputGroupCall/)
* Telegram docs : [core.telegram.org/type/InputGroupCall](https://core.telegram.org/type/InputGroupCall)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputGroupCall`](../../constructor/inputGroupCall/README.md) | `#d8aa840f` | Points to a specific group call |
| [`inputGroupCallSlug`](../../constructor/inputGroupCallSlug/README.md) | `#fe06823f` | Identify a conference call using the slug from its invitation link |
| [`inputGroupCallInviteMessage`](../../constructor/inputGroupCallInviteMessage/README.md) | `#8c10603f` | Identifies a conference call using its messageActionConferenceCall invitation service message |

## Signature

```tl
inputGroupCall#d8aa840f id:long access_hash:long = InputGroupCall;
inputGroupCallSlug#fe06823f slug:string = InputGroupCall;
inputGroupCallInviteMessage#8c10603f msg_id:int = InputGroupCall;
```

## Used by

### Accepted by 27

[`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.deleteConferenceCallParticipants`](../../method/phone.deleteConferenceCallParticipants/README.md) , [`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md) , [`phone.deleteGroupCallParticipantMessages`](../../method/phone.deleteGroupCallParticipantMessages/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md) , [`phone.editGroupCallTitle`](../../method/phone.editGroupCallTitle/README.md) , [`phone.exportGroupCallInvite`](../../method/phone.exportGroupCallInvite/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.getGroupCallChainBlocks`](../../method/phone.getGroupCallChainBlocks/README.md) , [`phone.getGroupCallStars`](../../method/phone.getGroupCallStars/README.md) , [`phone.getGroupCallStreamChannels`](../../method/phone.getGroupCallStreamChannels/README.md) , [`phone.getGroupParticipants`](../../method/phone.getGroupParticipants/README.md) , [`phone.inviteConferenceCallParticipant`](../../method/phone.inviteConferenceCallParticipant/README.md) , [`phone.inviteToGroupCall`](../../method/phone.inviteToGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.joinGroupCallPresentation`](../../method/phone.joinGroupCallPresentation/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md) , [`phone.leaveGroupCallPresentation`](../../method/phone.leaveGroupCallPresentation/README.md) , [`phone.saveDefaultSendAs`](../../method/phone.saveDefaultSendAs/README.md) , [`phone.sendConferenceCallBroadcast`](../../method/phone.sendConferenceCallBroadcast/README.md) , [`phone.sendGroupCallEncryptedMessage`](../../method/phone.sendGroupCallEncryptedMessage/README.md) , [`phone.sendGroupCallMessage`](../../method/phone.sendGroupCallMessage/README.md) , [`phone.startScheduledGroupCall`](../../method/phone.startScheduledGroupCall/README.md) , [`phone.toggleGroupCallRecord`](../../method/phone.toggleGroupCallRecord/README.md) , [`phone.toggleGroupCallSettings`](../../method/phone.toggleGroupCallSettings/README.md) , [`phone.toggleGroupCallStartSubscription`](../../method/phone.toggleGroupCallStartSubscription/README.md)

### Contained in 14

[`channelAdminLogEventActionDiscardGroupCall`](../../constructor/channelAdminLogEventActionDiscardGroupCall/README.md) , [`channelAdminLogEventActionStartGroupCall`](../../constructor/channelAdminLogEventActionStartGroupCall/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md) , [`messageActionGroupCall`](../../constructor/messageActionGroupCall/README.md) , [`messageActionGroupCallScheduled`](../../constructor/messageActionGroupCallScheduled/README.md) , [`messageActionInviteToGroupCall`](../../constructor/messageActionInviteToGroupCall/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md) , [`updateDeleteGroupCallMessages`](../../constructor/updateDeleteGroupCallMessages/README.md) , [`updateGroupCallChainBlocks`](../../constructor/updateGroupCallChainBlocks/README.md) , [`updateGroupCallEncryptedMessage`](../../constructor/updateGroupCallEncryptedMessage/README.md) , [`updateGroupCallMessage`](../../constructor/updateGroupCallMessage/README.md) , [`updateGroupCallParticipants`](../../constructor/updateGroupCallParticipants/README.md)

## Layer history

* [Layer 122](../../layer/122/README.md) : Added
