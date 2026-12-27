[Overview](../../README.md) / [Types](../../types.md) / [chatlists](../../types.md#chatlists) / ExportedInvites

# chatlists.ExportedInvites

A list of exported chat folder deep links

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/chatlists.ExportedInvites/](https://tl.liveproto.dev/type/chatlists.ExportedInvites/)
* Telegram docs : [core.telegram.org/type/chatlists.ExportedInvites](https://core.telegram.org/type/chatlists.ExportedInvites)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatlists.exportedInvites`](../../constructor/chatlists.exportedInvites/README.md) | `#10ab6dc7` | Info about multiple chat folder deep links |

## Signature

```tl
chatlists.exportedInvites#10ab6dc7 invites:Vector<ExportedChatlistInvite> chats:Vector<Chat> users:Vector<User> = chatlists.ExportedInvites;
```

## Used by

### Returned by 1

[`chatlists.getExportedInvites`](../../method/chatlists.getExportedInvites/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
