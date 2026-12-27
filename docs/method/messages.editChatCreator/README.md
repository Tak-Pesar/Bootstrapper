[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editChatCreator

# messages.editChatCreator

Transfer the ownership of a basic group, supergroup or channel to another user, see here for the full flow

```tl
messages.editChatCreator#f743b857 peer:InputPeer user_id:InputUser password:InputCheckPasswordSRP = Updates;
```

* ID : `#f743b857`
* Schema : API , Layer 233
* Added : [Layer 223](../../layer/223/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editChatCreator/](https://tl.liveproto.dev/method/messages.editChatCreator/)
* Telegram docs : [core.telegram.org/method/messages.editChatCreator](https://core.telegram.org/method/messages.editChatCreator)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Owned group/supergroup/channel |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | ID of the new owner |
| `password` | [`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md) | Required | The current account's 2FA password |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNELS_ADMIN_PUBLIC_TOO_MUCH` | You're admin of too many public channels, make some channels private to change the username of this channel |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_MEMBER_ADD_FAILED` | Could not add participants |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `PASSWORD_HASH_INVALID` | The provided password hash is invalid |
| 400 | `PASSWORD_MISSING` | You must enable 2FA before executing this operation |
| 400 | `PASSWORD_TOO_FRESH_%d` | The password was modified less than 24 hours ago, try again in %d seconds |
| 400 | `SESSION_TOO_FRESH_%d` | This session was created less than 24 hours ago, try again in %d seconds |
| 400 | `SRP_ID_INVALID` | Invalid SRP ID provided |
| 400 | `USERS_TOO_MUCH` | The maximum number of users has been exceeded (to create a chat, for example) |
| 403 | `USER_CHANNELS_TOO_MUCH` | One of the users you tried to add is already in too many channels/supergroups |
| 400 | `USER_NOT_MUTUAL_CONTACT` | The provided user is not a mutual contact |
| 403 | `USER_PRIVACY_RESTRICTED` | The user's privacy settings do not allow you to do this |

## Related

[`messages.getFutureChatCreatorAfterLeave`](../../method/messages.getFutureChatCreatorAfterLeave/README.md) , [`messages.editChatAbout`](../../method/messages.editChatAbout/README.md) , [`messages.editChatAdmin`](../../method/messages.editChatAdmin/README.md) , [`messages.editChatPhoto`](../../method/messages.editChatPhoto/README.md) , [`messages.editChatTitle`](../../method/messages.editChatTitle/README.md) , [`messages.editChatParticipantRank`](../../method/messages.editChatParticipantRank/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.editChatDefaultBannedRights`](../../method/messages.editChatDefaultBannedRights/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Added
