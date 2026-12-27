[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / checkChatInvite

# messages.checkChatInvite

Check the validity of a chat invite link and get basic info about it

```tl
messages.checkChatInvite#3eadb1bb hash:string = ChatInvite;
```

* ID : `#3eadb1bb`
* Schema : API , Layer 233
* Added : [Layer 28](../../layer/28/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.checkChatInvite/](https://tl.liveproto.dev/method/messages.checkChatInvite/)
* Telegram docs : [core.telegram.org/method/messages.checkChatInvite](https://core.telegram.org/method/messages.checkChatInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `string` | Required | Invite hash from chat invite deep link |

## Result

[`ChatInvite`](../../type/ChatInvite/README.md)

Constructors that can be returned : [`chatInviteAlready`](../../constructor/chatInviteAlready/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md) , [`chatInvitePeek`](../../constructor/chatInvitePeek/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `INVITE_HASH_EMPTY` | The invite hash is empty |
| 406 | `INVITE_HASH_EXPIRED` | The invite link has expired |
| 400 | `INVITE_HASH_INVALID` | The invite hash is invalid |

## Related

[`messages.exportChatInvite`](../../method/messages.exportChatInvite/README.md) , [`messages.importChatInvite`](../../method/messages.importChatInvite/README.md) , [`messages.deleteExportedChatInvite`](../../method/messages.deleteExportedChatInvite/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.deleteRevokedExportedChatInvites`](../../method/messages.deleteRevokedExportedChatInvites/README.md)

## Layer history

* [Layer 28](../../layer/28/README.md) : Added
