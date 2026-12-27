[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / migrateChat

# messages.migrateChat

Turn a basic group into a supergroup

```tl
messages.migrateChat#a2875319 chat_id:long = Updates;
```

* ID : `#a2875319`
* Schema : API , Layer 233
* Added : [Layer 41](../../layer/41/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.migrateChat/](https://tl.liveproto.dev/method/messages.migrateChat/)
* Telegram docs : [core.telegram.org/method/messages.migrateChat](https://core.telegram.org/method/messages.migrateChat)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chat_id` | `long` | Required | Basic group to migrate |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNELS_TOO_MUCH` | You have joined too many channels/supergroups |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 500 | `CHAT_INVALID` | Invalid chat |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.addChatUser`](../../method/messages.addChatUser/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md) , [`messages.deleteChatUser`](../../method/messages.deleteChatUser/README.md) , [`messages.editChatAbout`](../../method/messages.editChatAbout/README.md) , [`messages.editChatAdmin`](../../method/messages.editChatAdmin/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 41](../../layer/41/README.md) : Added
