[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getExportedChatInvites

# messages.getExportedChatInvites

Get info about the chat invites of a specific chat

```tl
messages.getExportedChatInvites#a2b5a3f6 flags:# revoked:flags.3?true peer:InputPeer admin_id:InputUser offset_date:flags.2?int offset_link:flags.2?string limit:int = messages.ExportedChatInvites;
```

* ID : `#a2b5a3f6`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getExportedChatInvites/](https://tl.liveproto.dev/method/messages.getExportedChatInvites/)
* Telegram docs : [core.telegram.org/method/messages.getExportedChatInvites](https://core.telegram.org/method/messages.getExportedChatInvites)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `revoked` | `true` | Flag `flags.3` | Whether to fetch revoked chat invites |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Chat |
| `admin_id` | [`InputUser`](../../type/InputUser/README.md) | Required | Whether to only fetch chat invites from this admin |
| `offset_date` | `int` | Optional `flags.2` | Offsets for pagination, for more info click here |
| `offset_link` | `string` | Optional `flags.2` | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`messages.ExportedChatInvites`](../../type/messages.ExportedChatInvites/README.md)

Constructors that can be returned : [`messages.exportedChatInvites`](../../constructor/messages.exportedChatInvites/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ADMIN_ID_INVALID` | The specified admin ID is invalid |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.deleteExportedChatInvite`](../../method/messages.deleteExportedChatInvite/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.deleteRevokedExportedChatInvites`](../../method/messages.deleteRevokedExportedChatInvites/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md) , [`messages.exportChatInvite`](../../method/messages.exportChatInvite/README.md) , [`messages.importChatInvite`](../../method/messages.importChatInvite/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
