[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / createChat

# messages.createChat

Creates a new chat

```tl
messages.createChat#92ceddd4 flags:# users:Vector<InputUser> title:string ttl_period:flags.0?int = messages.InvitedUsers;
```

* ID : `#92ceddd4`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.createChat/](https://tl.liveproto.dev/method/messages.createChat/)
* Telegram docs : [core.telegram.org/method/messages.createChat](https://core.telegram.org/method/messages.createChat)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `users` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Required | List of user IDs to be invited |
| `title` | `string` | Required | Chat name |
| `ttl_period` | `int` | Optional `flags.0` | Time-to-live of all messages that will be sent in the chat: once message.date+message.ttl\_period === time(), the message will be deleted on the server, and must be deleted locally as well. You can use [messages.setDefaultHistoryTTL](../../method/messages.setDefaultHistoryTTL/README.md) to edit this value later |

## Result

[`messages.InvitedUsers`](../../type/messages.InvitedUsers/README.md)

Constructors that can be returned : [`messages.invitedUsers`](../../constructor/messages.invitedUsers/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 500 | `CHAT_ID_GENERATE_FAILED` | Failure while generating the chat ID |
| 400 | `CHAT_INVALID` | Invalid chat |
| 400 | `CHAT_MEMBER_ADD_FAILED` | Could not add participants |
| 400 | `CHAT_TITLE_EMPTY` | No chat title provided |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `TTL_PERIOD_INVALID` | The specified TTL period is invalid |
| 400 | `USERS_TOO_FEW` | Not enough users (to create a chat, for example) |
| 406 | `USER_RESTRICTED` | You're spamreported, you can't create channels or chats |

## Related

[`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.migrateChat`](../../method/messages.migrateChat/README.md) , [`messages.addChatUser`](../../method/messages.addChatUser/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md) , [`messages.deleteChatUser`](../../method/messages.deleteChatUser/README.md) , [`messages.editChatAbout`](../../method/messages.editChatAbout/README.md) , [`messages.editChatAdmin`](../../method/messages.editChatAdmin/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 150](../../layer/150/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
