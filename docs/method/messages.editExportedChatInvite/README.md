[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editExportedChatInvite

# messages.editExportedChatInvite

Edit an exported chat invite

```tl
messages.editExportedChatInvite#bdca2f75 flags:# revoked:flags.2?true peer:InputPeer link:string expire_date:flags.0?int usage_limit:flags.1?int request_needed:flags.3?Bool title:flags.4?string = messages.ExportedChatInvite;
```

* ID : `#bdca2f75`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editExportedChatInvite/](https://tl.liveproto.dev/method/messages.editExportedChatInvite/)
* Telegram docs : [core.telegram.org/method/messages.editExportedChatInvite](https://core.telegram.org/method/messages.editExportedChatInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `revoked` | `true` | Flag `flags.2` | Whether to revoke the chat invite |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Chat |
| `link` | `string` | Required | Invite link |
| `expire_date` | `int` | Optional `flags.0` | New expiration date |
| `usage_limit` | `int` | Optional `flags.1` | Maximum number of users that can join using this link |
| `request_needed` | [`Bool`](../../type/Bool/README.md) | Optional `flags.3` | Whether admin confirmation is required before admitting each separate user into the chat |
| `title` | `string` | Optional `flags.4` | Description of the invite link, visible only to administrators |

## Result

[`messages.ExportedChatInvite`](../../type/messages.ExportedChatInvite/README.md)

Constructors that can be returned : [`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md) , [`messages.exportedChatInviteReplaced`](../../constructor/messages.exportedChatInviteReplaced/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_INVITE_PERMANENT` | You can't set an expiration date on permanent invite links |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 403 | `EDIT_BOT_INVITE_FORBIDDEN` | Normal users can't edit invites that were created by bots |
| 400 | `INVITE_HASH_EXPIRED` | The invite link has expired |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USAGE_LIMIT_INVALID` | The specified usage limit is invalid |

## Related

[`messages.deleteExportedChatInvite`](../../method/messages.deleteExportedChatInvite/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.deleteRevokedExportedChatInvites`](../../method/messages.deleteRevokedExportedChatInvites/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md) , [`messages.exportChatInvite`](../../method/messages.exportChatInvite/README.md) , [`messages.importChatInvite`](../../method/messages.importChatInvite/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Added
