[Overview](../../README.md) / [Methods](../../methods.md) / [chatlists](../../methods.md#chatlists) / getExportedInvites

# chatlists.getExportedInvites

List all chat folder deep links associated to a folder

```tl
chatlists.getExportedInvites#ce03da83 chatlist:InputChatlist = chatlists.ExportedInvites;
```

* ID : `#ce03da83`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/chatlists.getExportedInvites/](https://tl.liveproto.dev/method/chatlists.getExportedInvites/)
* Telegram docs : [core.telegram.org/method/chatlists.getExportedInvites](https://core.telegram.org/method/chatlists.getExportedInvites)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chatlist` | [`InputChatlist`](../../type/InputChatlist/README.md) | Required | The folder |

## Result

[`chatlists.ExportedInvites`](../../type/chatlists.ExportedInvites/README.md)

Constructors that can be returned : [`chatlists.exportedInvites`](../../constructor/chatlists.exportedInvites/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILTER_ID_INVALID` | The specified filter ID is invalid |

## Related

[`chatlists.deleteExportedInvite`](../../method/chatlists.deleteExportedInvite/README.md) , [`chatlists.editExportedInvite`](../../method/chatlists.editExportedInvite/README.md) , [`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md) , [`chatlists.exportChatlistInvite`](../../method/chatlists.exportChatlistInvite/README.md) , [`chatlists.joinChatlistInvite`](../../method/chatlists.joinChatlistInvite/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
