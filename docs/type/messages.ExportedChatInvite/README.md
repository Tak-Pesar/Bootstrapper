[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / ExportedChatInvite

# messages.ExportedChatInvite

Contains info about a chat invite, and eventually a pointer to the newest chat invite

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.ExportedChatInvite/](https://tl.liveproto.dev/type/messages.ExportedChatInvite/)
* Telegram docs : [core.telegram.org/type/messages.ExportedChatInvite](https://core.telegram.org/type/messages.ExportedChatInvite)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.exportedChatInvite`](../../constructor/messages.exportedChatInvite/README.md) | `#1871be50` | Info about a chat invite |
| [`messages.exportedChatInviteReplaced`](../../constructor/messages.exportedChatInviteReplaced/README.md) | `#222600ef` | The specified chat invite was replaced with another one |

## Signature

```tl
messages.exportedChatInvite#1871be50 invite:ExportedChatInvite users:Vector<User> = messages.ExportedChatInvite;
messages.exportedChatInviteReplaced#222600ef invite:ExportedChatInvite new_invite:ExportedChatInvite users:Vector<User> = messages.ExportedChatInvite;
```

## Used by

### Returned by 2

[`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
