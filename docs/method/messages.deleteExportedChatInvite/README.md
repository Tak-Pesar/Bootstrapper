[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteExportedChatInvite

# messages.deleteExportedChatInvite

Delete a chat invite

```tl
messages.deleteExportedChatInvite#d464a42b peer:InputPeer link:string = Bool;
```

* ID : `#d464a42b`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteExportedChatInvite/](https://tl.liveproto.dev/method/messages.deleteExportedChatInvite/)
* Telegram docs : [core.telegram.org/method/messages.deleteExportedChatInvite](https://core.telegram.org/method/messages.deleteExportedChatInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |
| `link` | `string` | Required | Invite link |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `INVITE_HASH_EXPIRED` | The invite link has expired |
| 400 | `INVITE_REVOKED_MISSING` | The specified invite link was already revoked or is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deleteRevokedExportedChatInvites`](../../method/messages.deleteRevokedExportedChatInvites/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md) , [`messages.exportChatInvite`](../../method/messages.exportChatInvite/README.md) , [`messages.importChatInvite`](../../method/messages.importChatInvite/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
