[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / inviteToGroupCall

# phone.inviteToGroupCall

Invite a set of users to a video chat/livestream ; cannot be used for live stories or conference calls

```tl
phone.inviteToGroupCall#7b393160 call:InputGroupCall users:Vector<InputUser> = Updates;
```

* ID : `#7b393160`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.inviteToGroupCall/](https://tl.liveproto.dev/method/phone.inviteToGroupCall/)
* Telegram docs : [core.telegram.org/method/phone.inviteToGroupCall](https://core.telegram.org/method/phone.inviteToGroupCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | The video chat/livestream |
| `users` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Required | The users to invite |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `CHAT_TYPE_INVALID` | The specified user type is invalid |
| 403 | `GROUPCALL_FORBIDDEN` | The specified group call cannot be used in this context |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |
| 400 | `INVITE_FORBIDDEN_WITH_JOINAS` | If the user has anonymously joined a group call as a channel, they can't invite other users to the group call because that would cause deanonymization, because the invite would be sent using the original user ID, not the anonymized channel ID |
| 400 | `USER_ALREADY_INVITED` | You have already invited this user |
| 403 | `USER_NOT_PARTICIPANT` | You're not a member of this supergroup/channel |

## Related

[`phone.exportGroupCallInvite`](../../method/phone.exportGroupCallInvite/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md) , [`phone.declineConferenceCallInvite`](../../method/phone.declineConferenceCallInvite/README.md)

## Layer history

* [Layer 122](../../layer/122/README.md) : Added
