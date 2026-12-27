[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getExportedChatInvite

# messages.getExportedChatInvite

Get info about a chat invite

```tl
messages.getExportedChatInvite#73746f5c peer:InputPeer link:string = messages.ExportedChatInvite;
```

* ID : `#73746f5c`
* Schema : API , Layer 233
* Added : [Layer 125](../../layer/125/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getExportedChatInvite/](https://tl.liveproto.dev/method/messages.getExportedChatInvite/)
* Telegram docs : [core.telegram.org/method/messages.getExportedChatInvite](https://core.telegram.org/method/messages.getExportedChatInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Chat |
| `link` | `string` | Required | Invite link |

## Result

[`messages.ExportedChatInvite`](../../type/messages.ExportedChatInvite/README.md)

Constructors that can be returned : [`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md) , [`messages.exportedChatInviteReplaced`](../../constructor/messages.exportedChatInviteReplaced/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `INVITE_HASH_EXPIRED` | The invite link has expired |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.deleteExportedChatInvite`](../../method/messages.deleteExportedChatInvite/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.deleteRevokedExportedChatInvites`](../../method/messages.deleteRevokedExportedChatInvites/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md) , [`messages.exportChatInvite`](../../method/messages.exportChatInvite/README.md) , [`messages.importChatInvite`](../../method/messages.importChatInvite/README.md)

## Layer history

* [Layer 125](../../layer/125/README.md) : Added
