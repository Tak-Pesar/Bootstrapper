[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / ExportedChatInvites

# messages.ExportedChatInvites

Info about chat invites exported by a certain admin

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.ExportedChatInvites/](https://tl.liveproto.dev/type/messages.ExportedChatInvites/)
* Telegram docs : [core.telegram.org/type/messages.ExportedChatInvites](https://core.telegram.org/type/messages.ExportedChatInvites)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.exportedChatInvites`](../../constructor/messages.exportedChatInvites/README.md) | `#bdc62dcc` | Info about chat invites exported by a certain admin |

## Signature

```tl
messages.exportedChatInvites#bdc62dcc count:int invites:Vector<ExportedChatInvite> users:Vector<User> = messages.ExportedChatInvites;
```

## Used by

### Returned by 1

[`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
