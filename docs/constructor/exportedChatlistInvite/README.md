[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / exportedChatlistInvite

# exportedChatlistInvite

Exported chat folder deep link

```tl
exportedChatlistInvite#c5181ac flags:# title:string url:string peers:Vector<Peer> = ExportedChatlistInvite;
```

* ID : `#0c5181ac`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/exportedChatlistInvite/](https://tl.liveproto.dev/constructor/exportedChatlistInvite/)
* Telegram docs : [core.telegram.org/constructor/exportedChatlistInvite](https://core.telegram.org/constructor/exportedChatlistInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `title` | `string` | Required | Name of the link |
| `url` | `string` | Required | The chat folder deep link |
| `peers` | `Vector<`[`Peer`](../../type/Peer/README.md)`>` | Required | Peers to import |

## Type

[`ExportedChatlistInvite`](../../type/ExportedChatlistInvite/README.md)

## Related

[`chatInviteExported`](../../constructor/chatInviteExported/README.md) , [`channelAdminLogEventActionExportedInviteDelete`](../../constructor/channelAdminLogEventActionExportedInviteDelete/README.md) , [`channelAdminLogEventActionExportedInviteEdit`](../../constructor/channelAdminLogEventActionExportedInviteEdit/README.md) , [`channelAdminLogEventActionExportedInviteRevoke`](../../constructor/channelAdminLogEventActionExportedInviteRevoke/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md) , [`chatInviteAlready`](../../constructor/chatInviteAlready/README.md) , [`chatInviteImporter`](../../constructor/chatInviteImporter/README.md) , [`chatInvitePeek`](../../constructor/chatInvitePeek/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
