[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteChatUser

# messages.deleteChatUser

Deletes a user from a chat and sends a service message on it

```tl
messages.deleteChatUser#a2185cab flags:# revoke_history:flags.0?true chat_id:long user_id:InputUser = Updates;
```

* ID : `#a2185cab`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteChatUser/](https://tl.liveproto.dev/method/messages.deleteChatUser/)
* Telegram docs : [core.telegram.org/method/messages.deleteChatUser](https://core.telegram.org/method/messages.deleteChatUser)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `revoke_history` | `true` | Flag `flags.0` | Remove the entire chat history of the specified user in this chat |
| `chat_id` | `long` | Required | Chat ID |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User ID to be deleted |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |
| 400 | `USER_NOT_PARTICIPANT` | You're not a member of this supergroup/channel |

## Related

[`messages.addChatUser`](../../method/messages.addChatUser/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.deleteExportedChatInvite`](../../method/messages.deleteExportedChatInvite/README.md) , [`messages.deleteRevokedExportedChatInvites`](../../method/messages.deleteRevokedExportedChatInvites/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.migrateChat`](../../method/messages.migrateChat/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
