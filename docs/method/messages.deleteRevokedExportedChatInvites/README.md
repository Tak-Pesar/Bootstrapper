[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteRevokedExportedChatInvites

# messages.deleteRevokedExportedChatInvites

Delete all revoked chat invites

```tl
messages.deleteRevokedExportedChatInvites#56987bd5 peer:InputPeer admin_id:InputUser = Bool;
```

* ID : `#56987bd5`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteRevokedExportedChatInvites/](https://tl.liveproto.dev/method/messages.deleteRevokedExportedChatInvites/)
* Telegram docs : [core.telegram.org/method/messages.deleteRevokedExportedChatInvites](https://core.telegram.org/method/messages.deleteRevokedExportedChatInvites)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Chat |
| `admin_id` | [`InputUser`](../../type/InputUser/README.md) | Required | ID of the admin that originally generated the revoked chat invites |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ADMIN_ID_INVALID` | The specified admin ID is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deleteExportedChatInvite`](../../method/messages.deleteExportedChatInvite/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.checkChatInvite`](../../method/messages.checkChatInvite/README.md) , [`messages.exportChatInvite`](../../method/messages.exportChatInvite/README.md) , [`messages.importChatInvite`](../../method/messages.importChatInvite/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
