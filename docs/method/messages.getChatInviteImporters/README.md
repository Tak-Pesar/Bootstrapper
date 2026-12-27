[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getChatInviteImporters

# messages.getChatInviteImporters

Get info about the users that joined the chat using a specific chat invite

```tl
messages.getChatInviteImporters#df04dd4e flags:# requested:flags.0?true subscription_expired:flags.3?true peer:InputPeer link:flags.1?string q:flags.2?string offset_date:int offset_user:InputUser limit:int = messages.ChatInviteImporters;
```

* ID : `#df04dd4e`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getChatInviteImporters/](https://tl.liveproto.dev/method/messages.getChatInviteImporters/)
* Telegram docs : [core.telegram.org/method/messages.getChatInviteImporters](https://core.telegram.org/method/messages.getChatInviteImporters)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `requested` | `true` | Flag `flags.0` | If set, only returns info about users with pending join requests |
| `subscription_expired` | `true` | Flag `flags.3` | Set this flag if the link is a Telegram Star subscription link and only members with already expired subscription must be returned |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Chat |
| `link` | `string` | Optional `flags.1` | Invite link |
| `q` | `string` | Optional `flags.2` | Search for a user in the pending join requests list: only available when the requested flag is set, cannot be used together with a specific link |
| `offset_date` | `int` | Required | Offsets for pagination, for more info click here |
| `offset_user` | [`InputUser`](../../type/InputUser/README.md) | Required | User ID for pagination: if set, offset\_date must also be set |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`messages.ChatInviteImporters`](../../type/messages.ChatInviteImporters/README.md)

Constructors that can be returned : [`messages.chatInviteImporters`](../../constructor/messages.chatInviteImporters/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `INVITE_HASH_EXPIRED` | The invite link has expired |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `SEARCH_WITH_LINK_NOT_SUPPORTED` | You cannot provide a search query and an invite link at the same time |

## Related

[`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md) , [`messages.exportChatInvite`](../../method/messages.exportChatInvite/README.md) , [`messages.importChatInvite`](../../method/messages.importChatInvite/README.md) , [`messages.deleteExportedChatInvite`](../../method/messages.deleteExportedChatInvite/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.deleteRevokedExportedChatInvites`](../../method/messages.deleteRevokedExportedChatInvites/README.md)

## Layer history

* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Added
