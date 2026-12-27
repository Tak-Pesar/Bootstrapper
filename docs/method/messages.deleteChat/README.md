[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteChat

# messages.deleteChat

Delete a chat

```tl
messages.deleteChat#5bd0ee50 chat_id:long = Bool;
```

* ID : `#5bd0ee50`
* Schema : API , Layer 233
* Added : [Layer 123](../../layer/123/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteChat/](https://tl.liveproto.dev/method/messages.deleteChat/)
* Telegram docs : [core.telegram.org/method/messages.deleteChat](https://core.telegram.org/method/messages.deleteChat)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chat_id` | `long` | Required | Chat ID |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deleteChatUser`](../../method/messages.deleteChatUser/README.md) , [`messages.deleteExportedChatInvite`](../../method/messages.deleteExportedChatInvite/README.md) , [`messages.deleteRevokedExportedChatInvites`](../../method/messages.deleteRevokedExportedChatInvites/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.migrateChat`](../../method/messages.migrateChat/README.md) , [`messages.addChatUser`](../../method/messages.addChatUser/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 123](../../layer/123/README.md) : Added
