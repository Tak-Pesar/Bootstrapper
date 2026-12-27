[Overview](../../README.md) / [Methods](../../methods.md) / [chatlists](../../methods.md#chatlists) / editExportedInvite

# chatlists.editExportedInvite

Edit a chat folder deep link

```tl
chatlists.editExportedInvite#653db63d flags:# chatlist:InputChatlist slug:string title:flags.1?string peers:flags.2?Vector<InputPeer> = ExportedChatlistInvite;
```

* ID : `#653db63d`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/chatlists.editExportedInvite/](https://tl.liveproto.dev/method/chatlists.editExportedInvite/)
* Telegram docs : [core.telegram.org/method/chatlists.editExportedInvite](https://core.telegram.org/method/chatlists.editExportedInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `chatlist` | [`InputChatlist`](../../type/InputChatlist/README.md) | Required | Folder ID |
| `slug` | `string` | Required | slug obtained from the chat folder deep link |
| `title` | `string` | Optional `flags.1` | If set, sets a new name for the link |
| `peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Optional `flags.2` | If set, changes the list of peers shared with the link |

## Result

[`ExportedChatlistInvite`](../../type/ExportedChatlistInvite/README.md)

Constructors that can be returned : [`exportedChatlistInvite`](../../constructor/exportedChatlistInvite/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `FILTER_ID_INVALID` | The specified filter ID is invalid |
| 400 | `FILTER_NOT_SUPPORTED` | The specified filter cannot be used in this context |
| 400 | `INVITE_SLUG_EMPTY` | The specified invite slug is empty |
| 400 | `INVITE_SLUG_EXPIRED` | The specified chat folder link has expired |
| 400 | `PEERS_LIST_EMPTY` | The specified list of peers is empty |

## Related

[`chatlists.deleteExportedInvite`](../../method/chatlists.deleteExportedInvite/README.md) , [`chatlists.getExportedInvites`](../../method/chatlists.getExportedInvites/README.md) , [`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md) , [`chatlists.exportChatlistInvite`](../../method/chatlists.exportChatlistInvite/README.md) , [`chatlists.joinChatlistInvite`](../../method/chatlists.joinChatlistInvite/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
