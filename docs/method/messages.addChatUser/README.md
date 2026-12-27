[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / addChatUser

# messages.addChatUser

Adds a user to a chat and sends a service message on it

```tl
messages.addChatUser#cbc6d107 chat_id:long user_id:InputUser fwd_limit:int = messages.InvitedUsers;
```

* ID : `#cbc6d107`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.addChatUser/](https://tl.liveproto.dev/method/messages.addChatUser/)
* Telegram docs : [core.telegram.org/method/messages.addChatUser](https://core.telegram.org/method/messages.addChatUser)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chat_id` | `long` | Required | Chat ID |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User ID to be added |
| `fwd_limit` | `int` | Required | Number of last messages to be forwarded |

## Result

[`messages.InvitedUsers`](../../type/messages.InvitedUsers/README.md)

Constructors that can be returned : [`messages.invitedUsers`](../../constructor/messages.invitedUsers/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_GROUPS_BLOCKED` | This bot can't be added to groups |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_INVALID` | Invalid chat |
| 400 | `CHAT_MEMBER_ADD_FAILED` | Could not add participants |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USERS_TOO_MUCH` | The maximum number of users has been exceeded (to create a chat, for example) |
| 400 | `USER_ALREADY_PARTICIPANT` | The user is already in the group |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |
| 400 | `USER_IS_BLOCKED` | You were blocked by this user |
| 403 | `USER_NOT_MUTUAL_CONTACT` | The provided user is not a mutual contact |
| 403 | `USER_PRIVACY_RESTRICTED` | The user's privacy settings do not allow you to do this |
| 400 | `YOU_BLOCKED_USER` | You blocked this user |

## Related

[`messages.deleteChatUser`](../../method/messages.deleteChatUser/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.migrateChat`](../../method/messages.migrateChat/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md) , [`messages.editChatAbout`](../../method/messages.editChatAbout/README.md) , [`messages.editChatAdmin`](../../method/messages.editChatAdmin/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
